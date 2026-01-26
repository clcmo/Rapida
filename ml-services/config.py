from pydantic_settings import BaseSettings
from typing import List
import os


class Settings(BaseSettings):
    """
    Configurações da aplicação ML Service
    """
    # Application
    APP_NAME: str = "EduSystem ML Service"
    DEBUG: bool = True
    VERSION: str = "1.0.0"
    
    # Database
    DATABASE_URL: str = os.getenv(
        "DATABASE_URL",
        "postgresql://edusystem_user:edusystem_pass@postgres:5432/edusystem"
    )
    
    # Redis
    REDIS_URL: str = os.getenv(
        "REDIS_URL",
        "redis://redis:6379/1"
    )
    
    # API Laravel
    API_BASE_URL: str = os.getenv(
        "API_BASE_URL",
        "http://api:9000"
    )
    
    # CORS
    CORS_ORIGINS: List[str] = [
        "http://localhost",
        "http://localhost:80",
        "http://localhost:3000",
    ]
    
    # JWT
    SECRET_KEY: str = os.getenv(
        "SECRET_KEY",
        "your-secret-key-change-in-production"
    )
    ALGORITHM: str = "HS256"
    
    # ML Models
    MODELS_DIR: str = "/app/models"
    MODEL_VERSION: str = "v1.0"
    
    # Reports
    REPORTS_DIR: str = "/app/reports"
    TEMP_DIR: str = "/tmp/edusystem"
    
    # Celery
    CELERY_BROKER_URL: str = REDIS_URL
    CELERY_RESULT_BACKEND: str = REDIS_URL
    
    # ML Settings
    MIN_TRAINING_SAMPLES: int = 30
    TEST_SIZE: float = 0.2
    RANDOM_STATE: int = 42
    
    # Performance thresholds
    DROPOUT_RISK_THRESHOLD: float = 0.5
    LOW_PERFORMANCE_THRESHOLD: float = 6.0
    
    class Config:
        env_file = ".env"
        case_sensitive = True


settings = Settings()