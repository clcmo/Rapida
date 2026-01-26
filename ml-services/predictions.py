import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestRegressor, GradientBoostingRegressor
from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import mean_squared_error, r2_score
import joblib
import logging
from pathlib import Path
from typing import Dict, List, Tuple, Optional
from datetime import datetime

from app.core.config import settings

logger = logging.getLogger(__name__)


class PerformancePredictor:
    """
    Modelo de Machine Learning para predição de desempenho acadêmico
    """
    
    def __init__(self):
        self.model = None
        self.scaler = StandardScaler()
        self.feature_columns = [
            'previous_grades_avg',
            'attendance_rate',
            'assessments_count',
            'homework_completion_rate',
            'class_participation',
            'warnings_count',
            'age',
            'days_enrolled',
            'subject_difficulty_score'
        ]
        self.models_dir = Path(settings.MODELS_DIR)
        self.models_dir.mkdir(parents=True, exist_ok=True)
    
    def prepare_features(self, data: pd.DataFrame) -> pd.DataFrame:
        """
        Prepara features para o modelo
        """
        df = data.copy()
        
        # Calcular features derivadas
        if 'birth_date' in df.columns:
            df['age'] = (datetime.now() - pd.to_datetime(df['birth_date'])).dt.days / 365.25
        
        if 'enrollment_date' in df.columns:
            df['days_enrolled'] = (datetime.now() - pd.to_datetime(df['enrollment_date'])).dt.days
        
        # Preencher valores faltantes
        df = df.fillna({
            'attendance_rate': 100.0,
            'homework_completion_rate': 100.0,
            'class_participation': 5.0,
            'warnings_count': 0,
            'subject_difficulty_score': 5.0
        })
        
        return df[self.feature_columns]
    
    def train(self, training_data: pd.DataFrame, target_column: str = 'final_grade') -> Dict:
        """
        Treina o modelo de predição de desempenho
        
        Args:
            training_data: DataFrame com dados históricos
            target_column: Nome da coluna alvo
            
        Returns:
            Dict com métricas de avaliação do modelo
        """
        logger.info("Iniciando treinamento do modelo de predição de desempenho...")
        
        if len(training_data) < settings.MIN_TRAINING_SAMPLES:
            raise ValueError(
                f"Dados insuficientes para treinamento. "
                f"Mínimo: {settings.MIN_TRAINING_SAMPLES}, "
                f"Recebido: {len(training_data)}"
            )
        
        # Preparar features
        X = self.prepare_features(training_data)
        y = training_data[target_column]
        
        # Split train/test
        X_train, X_test, y_train, y_test = train_test_split(
            X, y, 
            test_size=settings.TEST_SIZE,
            random_state=settings.RANDOM_STATE
        )
        
        # Normalizar features
        X_train_scaled = self.scaler.fit_transform(X_train)
        X_test_scaled = self.scaler.transform(X_test)
        
        # Treinar modelo ensemble
        rf_model = RandomForestRegressor(
            n_estimators=100,
            max_depth=10,
            random_state=settings.RANDOM_STATE,
            n_jobs=-1
        )
        
        gb_model = GradientBoostingRegressor(
            n_estimators=100,
            max_depth=5,
            random_state=settings.RANDOM_STATE
        )
        
        # Treinar ambos os modelos
        rf_model.fit(X_train_scaled, y_train)
        gb_model.fit(X_train_scaled, y_train)
        
        # Usar o modelo com melhor performance
        rf_score = rf_model.score(X_test_scaled, y_test)
        gb_score = gb_model.score(X_test_scaled, y_test)
        
        if rf_score > gb_score:
            self.model = rf_model
            logger.info("Usando Random Forest (melhor performance)")
        else:
            self.model = gb_model
            logger.info("Usando Gradient Boosting (melhor performance)")
        
        # Avaliar modelo
        y_pred = self.model.predict(X_test_scaled)
        
        metrics = {
            'model_type': type(self.model).__name__,
            'r2_score': float(r2_score(y_test, y_pred)),
            'rmse': float(np.sqrt(mean_squared_error(y_test, y_pred))),
            'mae': float(np.mean(np.abs(y_test - y_pred))),
            'training_samples': len(X_train),
            'test_samples': len(X_test),
            'feature_importance': dict(zip(
                self.feature_columns,
                self.model.feature_importances_.tolist()
            )),
            'trained_at': datetime.now().isoformat()
        }
        
        # Cross-validation
        cv_scores = cross_val_score(
            self.model, X_train_scaled, y_train, 
            cv=5, scoring='r2'
        )
        metrics['cv_r2_mean'] = float(cv_scores.mean())
        metrics['cv_r2_std'] = float(cv_scores.std())
        
        logger.info(f"Modelo treinado com sucesso. R² Score: {metrics['r2_score']:.4f}")
        
        return metrics
    
    def predict(self, student_data: pd.DataFrame) -> List[Dict]:
        """
        Prediz o desempenho futuro de estudantes
        
        Args:
            student_data: DataFrame com dados dos estudantes
            
        Returns:
            Lista de dicionários com predições e análises
        """
        if self.model is None:
            raise ValueError("Modelo não treinado. Execute train() primeiro.")
        
        # Preparar features
        X = self.prepare_features(student_data)
        X_scaled = self.scaler.transform(X)
        
        # Fazer predições
        predictions = self.model.predict(X_scaled)
        
        # Calcular intervalos de confiança (estimativa simples)
        # Em produção, usar métodos mais robustos como Quantile Regression
        std_pred = predictions.std()
        
        results = []
        for idx, pred in enumerate(predictions):
            # Determinar nível de risco
            if pred < 5.0:
                risk_level = "high"
            elif pred < 7.0:
                risk_level = "medium"
            else:
                risk_level = "low"
            
            # Gerar recomendações
            recommendations = self._generate_recommendations(
                pred, 
                student_data.iloc[idx] if len(student_data) > 0 else {}
            )
            
            results.append({
                'predicted_grade': float(pred),
                'confidence_interval': {
                    'lower': float(max(0, pred - 1.96 * std_pred)),
                    'upper': float(min(10, pred + 1.96 * std_pred))
                },
                'risk_level': risk_level,
                'recommendations': recommendations
            })
        
        return results
    
    def _generate_recommendations(self, predicted_grade: float, student_data: Dict) -> List[str]:
        """
        Gera recomendações personalizadas baseadas na predição
        """
        recommendations = []
        
        if predicted_grade < 6.0:
            recommendations.append("Agendar reunião com pais urgentemente")
            recommendations.append("Considerar aulas de reforço")
            recommendations.append("Avaliar dificuldades específicas de aprendizagem")
        
        if student_data.get('attendance_rate', 100) < 75:
            recommendations.append("Trabalhar na melhoria da frequência")
            recommendations.append("Investigar motivos de ausências frequentes")
        
        if student_data.get('homework_completion_rate', 100) < 70:
            recommendations.append("Incentivar conclusão de tarefas de casa")
            recommendations.append("Verificar se há dificuldades com o conteúdo")
        
        if student_data.get('warnings_count', 0) > 2:
            recommendations.append("Atenção para questões comportamentais")
            recommendations.append("Conversar com coordenação pedagógica")
        
        if predicted_grade >= 7.0:
            recommendations.append("Manter acompanhamento regular")
            recommendations.append("Considerar atividades de enriquecimento")
        
        return recommendations
    
    def save_model(self, version: str = None) -> str:
        """
        Salva o modelo treinado
        """
        if self.model is None:
            raise ValueError("Nenhum modelo para salvar")
        
        version = version or settings.MODEL_VERSION
        timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
        
        model_path = self.models_dir / f"performance_model_{version}_{timestamp}.pkl"
        scaler_path = self.models_dir / f"scaler_{version}_{timestamp}.pkl"
        
        joblib.dump(self.model, model_path)
        joblib.dump(self.scaler, scaler_path)
        
        logger.info(f"Modelo salvo em: {model_path}")
        
        return str(model_path)
    
    def load_model(self, model_path: str, scaler_path: str = None):
        """
        Carrega um modelo previamente treinado
        """
        self.model = joblib.load(model_path)
        
        if scaler_path:
            self.scaler = joblib.load(scaler_path)
        
        logger.info(f"Modelo carregado de: {model_path}")


class DropoutRiskPredictor:
    """
    Modelo para predição de risco de evasão escolar
    """
    
    def __init__(self):
        self.model = None
        self.scaler = StandardScaler()
        self.feature_columns = [
            'attendance_rate',
            'average_grade',
            'warnings_count',
            'suspensions_count',
            'age',
            'days_since_last_parent_meeting',
            'socioeconomic_indicator',
            'special_needs'
        ]
    
    def predict_dropout_risk(self, student_data: pd.DataFrame) -> List[Dict]:
        """
        Prediz o risco de evasão para estudantes
        """
        # TODO: Implementar lógica de predição de evasão
        # Similar ao PerformancePredictor mas focado em classificação binária
        pass