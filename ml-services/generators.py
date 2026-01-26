from reportlab.lib import colors
from reportlab.lib.pagesizes import A4, letter
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import cm
from reportlab.platypus import (
    SimpleDocTemplate, Table, TableStyle, Paragraph, 
    Spacer, PageBreak, Image
)
from reportlab.lib.enums import TA_CENTER, TA_LEFT, TA_RIGHT
from datetime import datetime
import pandas as pd
from pathlib import Path
from typing import Dict, List, Optional
import logging

from app.core.config import settings

logger = logging.getLogger(__name__)


class ReportGenerator:
    """
    Gerador de relatórios em PDF para o sistema educacional
    """
    
    def __init__(self):
        self.reports_dir = Path(settings.REPORTS_DIR)
        self.reports_dir.mkdir(parents=True, exist_ok=True)
        self.styles = getSampleStyleSheet()
        self._setup_custom_styles()
    
    def _setup_custom_styles(self):
        """
        Configura estilos personalizados para o documento
        """
        # Título principal
        self.styles.add(ParagraphStyle(
            name='CustomTitle',
            parent=self.styles['Heading1'],
            fontSize=24,
            textColor=colors.HexColor('#1e40af'),
            spaceAfter=30,
            alignment=TA_CENTER,
            fontName='Helvetica-Bold'
        ))
        
        # Subtítulo
        self.styles.add(ParagraphStyle(
            name='CustomSubtitle',
            parent=self.styles['Heading2'],
            fontSize=14,
            textColor=colors.HexColor('#334155'),
            spaceAfter=12,
            fontName='Helvetica-Bold'
        ))
        
        # Texto do corpo
        self.styles.add(ParagraphStyle(
            name='CustomBody',
            parent=self.styles['BodyText'],
            fontSize=10,
            leading=14,
            alignment=TA_LEFT
        ))
    
    def generate_student_report_card(
        self, 
        student_data: Dict, 
        grades_data: List[Dict],
        year: int,
        semester: Optional[int] = None
    ) -> str:
        """
        Gera boletim escolar do aluno
        
        Args:
            student_data: Dados do aluno
            grades_data: Lista de notas por disciplina
            year: Ano letivo
            semester: Semestre (opcional)
            
        Returns:
            Caminho do arquivo PDF gerado
        """
        timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
        filename = f"boletim_{student_data['registration_number']}_{year}_{timestamp}.pdf"
        filepath = self.reports_dir / filename
        
        # Criar documento
        doc = SimpleDocTemplate(
            str(filepath),
            pagesize=A4,
            rightMargin=2*cm,
            leftMargin=2*cm,
            topMargin=2*cm,
            bottomMargin=2*cm
        )
        
        # Elementos do documento
        elements = []
        
        # Cabeçalho
        elements.append(Paragraph(
            "BOLETIM ESCOLAR",
            self.styles['CustomTitle']
        ))
        
        period = f"Ano Letivo: {year}"
        if semester:
            period += f" - {semester}º Semestre"
        
        elements.append(Paragraph(period, self.styles['CustomBody']))
        elements.append(Spacer(1, 0.5*cm))
        
        # Dados do aluno
        student_info = [
            ['Nome:', student_data.get('name', 'N/A')],
            ['Matrícula:', student_data.get('registration_number', 'N/A')],
            ['Turma:', student_data.get('class_name', 'N/A')],
            ['Data de Nascimento:', student_data.get('birth_date', 'N/A')],
        ]
        
        student_table = Table(student_info, colWidths=[4*cm, 12*cm])
        student_table.setStyle(TableStyle([
            ('FONTNAME', (0, 0), (0, -1), 'Helvetica-Bold'),
            ('FONTNAME', (1, 0), (1, -1), 'Helvetica'),
            ('FONTSIZE', (0, 0), (-1, -1), 10),
            ('BOTTOMPADDING', (0, 0), (-1, -1), 8),
        ]))
        
        elements.append(student_table)
        elements.append(Spacer(1, 1*cm))
        
        # Título das notas
        elements.append(Paragraph(
            "Desempenho Acadêmico",
            self.styles['CustomSubtitle']
        ))
        elements.append(Spacer(1, 0.3*cm))
        
        # Tabela de notas
        grades_header = [
            'Disciplina',
            'Professor',
            'Média',
            'Faltas',
            'Freq. %',
            'Situação'
        ]
        
        grades_rows = [grades_header]
        
        total_avg = 0
        total_subjects = len(grades_data)
        
        for grade in grades_data:
            situation = self._get_situation_label(
                grade.get('final_score', 0),
                grade.get('attendance_percentage', 100)
            )
            
            row = [
                grade.get('discipline_name', 'N/A'),
                grade.get('teacher_name', 'N/A'),
                f"{grade.get('final_score', 0):.1f}",
                str(grade.get('absences', 0)),
                f"{grade.get('attendance_percentage', 100):.0f}%",
                situation
            ]
            grades_rows.append(row)
            total_avg += grade.get('final_score', 0)
        
        # Adicionar média geral
        avg_general = total_avg / total_subjects if total_subjects > 0 else 0
        grades_rows.append([
            'MÉDIA GERAL',
            '',
            f"{avg_general:.1f}",
            '',
            '',
            self._get_situation_label(avg_general, 100)
        ])
        
        grades_table = Table(
            grades_rows,
            colWidths=[5*cm, 4*cm, 2*cm, 2*cm, 2*cm, 2*cm]
        )
        
        grades_table.setStyle(TableStyle([
            # Cabeçalho
            ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#1e40af')),
            ('TEXTCOLOR', (0, 0), (-1, 0), colors.whitesmoke),
            ('FONTNAME', (0, 0), (-1, 0), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, 0), 9),
            ('ALIGN', (0, 0), (-1, 0), 'CENTER'),
            
            # Corpo
            ('FONTNAME', (0, 1), (-1, -2), 'Helvetica'),
            ('FONTSIZE', (0, 1), (-1, -2), 9),
            ('ALIGN', (2, 1), (-1, -2), 'CENTER'),
            
            # Última linha (média geral)
            ('BACKGROUND', (0, -1), (-1, -1), colors.HexColor('#e2e8f0')),
            ('FONTNAME', (0, -1), (-1, -1), 'Helvetica-Bold'),
            ('ALIGN', (0, -1), (-1, -1), 'CENTER'),
            
            # Bordas
            ('GRID', (0, 0), (-1, -1), 0.5, colors.grey),
            ('LINEBELOW', (0, 0), (-1, 0), 2, colors.HexColor('#1e40af')),
            
            # Padding
            ('TOPPADDING', (0, 0), (-1, -1), 6),
            ('BOTTOMPADDING', (0, 0), (-1, -1), 6),
        ]))
        
        elements.append(grades_table)
        elements.append(Spacer(1, 1*cm))
        
        # Legenda
        elements.append(Paragraph(
            "<b>Legenda:</b> Aprovado: Média ≥ 7.0 e Frequência ≥ 75% | "
            "Recuperação: 5.0 ≤ Média < 7.0 | Reprovado: Média < 5.0 ou Frequência < 75%",
            self.styles['CustomBody']
        ))
        
        elements.append(Spacer(1, 1*cm))
        
        # Rodapé
        footer_text = f"Documento gerado em: {datetime.now().strftime('%d/%m/%Y às %H:%M')}"
        elements.append(Paragraph(footer_text, self.styles['CustomBody']))
        
        # Gerar PDF
        doc.build(elements)
        
        logger.info(f"Boletim gerado: {filepath}")
        
        return str(filepath)
    
    def _get_situation_label(self, grade: float, attendance: float) -> str:
        """
        Determina a situação do aluno baseado na média e frequência
        """
        if attendance < 75:
            return "Reprovado (Freq.)"
        elif grade >= 7.0:
            return "Aprovado"
        elif grade >= 5.0:
            return "Recuperação"
        else:
            return "Reprovado"
    
    def generate_class_performance_report(
        self,
        class_data: Dict,
        students_data: List[Dict],
        year: int
    ) -> str:
        """
        Gera relatório de desempenho da turma
        """
        timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
        filename = f"relatorio_turma_{class_data['code']}_{year}_{timestamp}.pdf"
        filepath = self.reports_dir / filename
        
        doc = SimpleDocTemplate(
            str(filepath),
            pagesize=A4,
            rightMargin=2*cm,
            leftMargin=2*cm,
            topMargin=2*cm,
            bottomMargin=2*cm
        )
        
        elements = []
        
        # Cabeçalho
        elements.append(Paragraph(
            "RELATÓRIO DE DESEMPENHO DA TURMA",
            self.styles['CustomTitle']
        ))
        elements.append(Spacer(1, 0.5*cm))
        
        # Informações da turma
        class_info = [
            ['Turma:', class_data.get('name', 'N/A')],
            ['Código:', class_data.get('code', 'N/A')],
            ['Ano Letivo:', str(year)],
            ['Total de Alunos:', str(len(students_data))],
        ]
        
        class_table = Table(class_info, colWidths=[4*cm, 12*cm])
        class_table.setStyle(TableStyle([
            ('FONTNAME', (0, 0), (0, -1), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, -1), 10),
            ('BOTTOMPADDING', (0, 0), (-1, -1), 8),
        ]))
        
        elements.append(class_table)
        elements.append(Spacer(1, 1*cm))
        
        # Estatísticas gerais
        elements.append(Paragraph(
            "Estatísticas Gerais",
            self.styles['CustomSubtitle']
        ))
        
        # Calcular estatísticas
        grades = [s.get('average_grade', 0) for s in students_data]
        
        if grades:
            stats = {
                'Média da Turma': f"{sum(grades) / len(grades):.2f}",
                'Maior Nota': f"{max(grades):.2f}",
                'Menor Nota': f"{min(grades):.2f}",
                'Aprovados': str(sum(1 for g in grades if g >= 7.0)),
                'Em Recuperação': str(sum(1 for g in grades if 5.0 <= g < 7.0)),
                'Reprovados': str(sum(1 for g in grades if g < 5.0)),
            }
            
            stats_data = [[k, v] for k, v in stats.items()]
            stats_table = Table(stats_data, colWidths=[6*cm, 4*cm])
            stats_table.setStyle(TableStyle([
                ('FONTNAME', (0, 0), (0, -1), 'Helvetica-Bold'),
                ('FONTSIZE', (0, 0), (-1, -1), 10),
                ('ALIGN', (1, 0), (1, -1), 'CENTER'),
                ('GRID', (0, 0), (-1, -1), 0.5, colors.grey),
                ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor('#f1f5f9')),
                ('TOPPADDING', (0, 0), (-1, -1), 6),
                ('BOTTOMPADDING', (0, 0), (-1, -1), 6),
            ]))
            
            elements.append(stats_table)
        
        elements.append(Spacer(1, 1*cm))
        
        # Rodapé
        footer_text = f"Documento gerado em: {datetime.now().strftime('%d/%m/%Y às %H:%M')}"
        elements.append(Paragraph(footer_text, self.styles['CustomBody']))
        
        # Gerar PDF
        doc.build(elements)
        
        logger.info(f"Relatório de turma gerado: {filepath}")
        
        return str(filepath)