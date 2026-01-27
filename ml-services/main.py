from fastapi import FastAPI, Depends, HTTPException, status
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse
import logging
from contextlib import asynccontextmanager

from app.api import ml_router, reports_router
from app.core.config import settings
from app.core.database import engine
from app.models import Base

# Configurar logging
logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(name)s - %(levelname)s - %(message)s'
)
logger = logging.getLogger(__name__)


@asynccontextmanager
async def lifespan(app: FastAPI):
    """
    Gerenciamento do ciclo de vida da aplicação
    """
    logger.info("Starting EduSystem ML Service...")
    
    # Criar tabelas do banco (se necessário)
    # Base.metadata.create_all(bind=engine)
    
    logger.info("ML Service started successfully!")
    
    yield
    
    logger.info("Shutting down ML Service...")


# Inicializar aplicação
app = FastAPI(
    title="EduSystem ML Service",
    description="Serviço de Machine Learning e Geração de Relatórios",
    version="1.0.0",
    docs_url="/ml/docs",
    redoc_url="/ml/redoc",
    openapi_url="/ml/openapi.json",
    lifespan=lifespan
)

# Configurar CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=settings.CORS_ORIGINS,
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


# Health check
@app.get("/ml/health")
async def health_check():
    """
    Verificação de saúde do serviço
    """
    return {
        "status": "healthy",
        "service": "ML Service",
        "version": "1.0.0"
    }


# Incluir routers
app.include_router(ml_router, prefix="/ml", tags=["Machine Learning"])
app.include_router(reports_router, prefix="/ml/reports", tags=["Reports"])


# Handler de exceções global
@app.exception_handler(Exception)
async def global_exception_handler(request, exc):
    logger.error(f"Unhandled exception: {exc}", exc_info=True)
    return JSONResponse(
        status_code=status.HTTP_500_INTERNAL_SERVER_ERROR,
        content={
            "detail": "Internal server error",
            "message": str(exc) if settings.DEBUG else "An error occurred"
        }
    )


if __name__ == "__main__":
    import uvicorn
    
    uvicorn.run(
        "main:app",
        host="0.0.0.0",
        port=8001,
        reload=settings.DEBUG,
        log_level="info"
    )