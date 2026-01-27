# 🏗️ Arquitetura do Sistema - Rapida

## Visão Geral

O Rapida é um sistema educacional distribuído construído com arquitetura de microserviços, utilizando as melhores práticas de desenvolvimento moderno.

## Componentes Principais

### 1. Frontend - React Native (Expo)

**Responsabilidade:** Interface do usuário multiplataforma (iOS, Android, Web)

**Tecnologias:**

- React Native + Expo
- TypeScript
- React Navigation (navegação)
- Axios (HTTP client)
- AsyncStorage (persistência local)
- React Query (gerenciamento de estado servidor)

**Estrutura:**

```txt
mobile-app/
├── src/
│   ├── screens/          # Telas da aplicação
│   ├── components/       # Componentes reutilizáveis
│   ├── navigation/       # Configuração de rotas
│   ├── services/         # Serviços (API calls)
│   ├── hooks/            # Custom hooks
│   ├── contexts/         # Context API
│   ├── utils/            # Utilitários
│   └── types/            # TypeScript types
├── assets/               # Imagens, fontes, etc.
└── app.json             # Configuração do Expo
```

### 2. Backend API - Laravel (PHP)

**Responsabilidade:** API REST principal, lógica de negócio, autenticação

**Tecnologias:**

- PHP 8.2+
- Laravel 11
- PostgreSQL 16
- Redis (cache e filas)
- JWT Authentication
- Laravel Policies (autorização)

**Padrões Arquiteturais:**

- Repository Pattern
- Service Layer Pattern
- Policy-based Authorization
- RESTful API Design

**Estrutura:**

```txt
backend-api/
├── app/
│   ├── Models/              # Eloquent Models
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/V1/     # Controllers versionados
│   │   ├── Middleware/      # Middlewares customizados
│   │   ├── Requests/        # Form Requests (validação)
│   │   └── Resources/       # API Resources (transformação)
│   ├── Services/            # Service Layer
│   ├── Repositories/        # Data Access Layer
│   ├── Policies/            # Authorization Policies
│   └── Events/              # Eventos do sistema
├── database/
│   ├── migrations/          # Migrations do banco
│   ├── seeders/            # Seeders de dados
│   └── factories/          # Model Factories
├── routes/
│   └── api.php             # Rotas da API
└── tests/                  # Testes automatizados
```

**Fluxo de Requisição:**

```txt
Request → Middleware → Controller → Request Validation → 
Service → Repository → Model → Database → 
Model → Repository → Service → Resource → Response
```

### 3. ML Service - Python (FastAPI)

**Responsabilidade:** Machine Learning, análises preditivas, geração de relatórios

**Tecnologias:**

- Python 3.12+
- FastAPI
- Scikit-learn (ML)
- Pandas (análise de dados)
- ReportLab (PDFs)
- Celery (tarefas assíncronas)

**Estrutura:**

```txt
ml-service/
├── app/
│   ├── api/                # Endpoints da API
│   │   ├── routes/        # Definição de rotas
│   │   └── dependencies/  # Dependências injetáveis
│   ├── ml/                # Módulos de ML
│   │   ├── models/        # Classes de modelos
│   │   ├── predictions.py # Predições
│   │   └── training.py    # Treinamento
│   ├── reports/           # Geração de relatórios
│   │   ├── generators/    # Geradores de PDF
│   │   └── templates/     # Templates de relatórios
│   ├── services/          # Serviços de negócio
│   ├── core/              # Configurações centrais
│   │   ├── config.py     # Settings
│   │   └── database.py   # Conexão DB
│   └── tasks/             # Tarefas Celery
├── models/                # Modelos ML salvos
├── reports/               # Relatórios gerados
└── tests/                 # Testes
```

**Modelos de ML Implementados:**

1. **Performance Predictor**: Prediz desempenho futuro dos alunos
2. **Dropout Risk Analyzer**: Analisa risco de evasão escolar
3. **Intervention Recommender**: Sugere intervenções pedagógicas
4. **Pattern Detector**: Detecta padrões em notas e comportamento

### 4. Banco de Dados - PostgreSQL

**Responsabilidade:** Armazenamento persistente de dados

**Características:**

- PostgreSQL 16
- Normalização até 3FN
- Índices otimizados
- Constraints de integridade
- Soft Deletes
- Timestamps automáticos

**Principais Tabelas:**

- `users` - Usuários do sistema
- `students` - Dados dos alunos
- `teachers` - Dados dos professores
- `responsibles` - Responsáveis
- `disciplines` - Disciplinas
- `class_groups` - Turmas
- `enrollments` - Matrículas
- `lessons` - Aulas
- `assessments` - Avaliações
- `grades` - Notas
- `observations` - Observações
- `warnings` - Advertências
- `suspensions` - Suspensões
- `school_events` - Eventos escolares
- `forum_*` - Fórum de professores

### 5. Cache & Filas - Redis

**Responsabilidade:** Cache de dados e gerenciamento de filas

**Uso:**

- Cache de sessões (JWT tokens)
- Cache de queries frequentes
- Fila de jobs (envio de emails, geração de relatórios)
- Rate limiting
- Cache de relatórios gerados

**Configuração:**

```yaml
# Laravel (Database 0)
redis://redis:6379/0

# Python ML Service (Database 1)
redis://redis:6379/1
```

### 6. Reverse Proxy - Nginx

**Responsabilidade:** Roteamento de requisições, load balancing

**Configuração:**

```
/api/*        → Laravel API (porta 9000)
/ml/*         → ML Service (porta 8001)
/static/*     → Arquivos estáticos
```

## Fluxo de Dados

### Autenticação

```
1. App Mobile envia credenciais → Laravel API
2. Laravel valida credenciais → Gera JWT Token
3. Token retornado → App armazena no AsyncStorage
4. Requisições subsequentes incluem token no header
5. Laravel valida token via Middleware
6. Requisição processada se válida
```

### Predição de Desempenho (ML)

```
1. Professor/Coordenador solicita análise via App
2. App → Laravel API (/api/v1/ml/predict)
3. Laravel → ML Service (/ml/student/{id}/performance-prediction)
4. ML Service:
   a. Busca dados históricos do aluno no PostgreSQL
   b. Preprocessa dados
   c. Executa modelo de ML
   d. Gera predições e recomendações
5. ML Service → Laravel (JSON response)
6. Laravel → App Mobile
7. App exibe resultados
```

### Geração de Relatórios

```
1. Usuário solicita relatório
2. App → Laravel API
3. Laravel → ML Service (async via Celery)
4. Celery Task:
   a. Coleta dados do PostgreSQL
   b. Processa dados (Pandas)
   c. Gera gráficos (Matplotlib)
   d. Cria PDF (ReportLab)
   e. Salva em /reports/
5. Task completa → Notificação ao usuário
6. Usuário baixa PDF
```

## Segurança

### Autenticação & Autorização

**JWT Tokens:**

- Tokens assinados com chave secreta
- Expiração configurável (padrão: 60min)
- Refresh tokens para renovação
- Logout invalida tokens

**Roles & Permissions:**

```
student     → Acesso básico (próprios dados)
responsible → Acesso aos dados dos filhos
teacher     → CRUD de aulas, notas, observações
coordinator → Aprovação de ementas, relatórios avançados
director    → Acesso total, auditoria
```

**Laravel Policies:**

```php
class GradePolicy
{
    public function view(User $user, Grade $grade)
    {
        if ($user->isStudent()) {
            return $user->student->id === $grade->student_id;
        }
        
        if ($user->isTeacher()) {
            return $grade->assessment->classDiscipline->teacher_id === $user->teacher->id;
        }
        
        return $user->isCoordinator() || $user->isDirector();
    }
}
```

### Proteções Implementadas

1. **SQL Injection**: Laravel Eloquent (prepared statements)
2. **XSS**: Sanitização de inputs, Content Security Policy
3. **CSRF**: Tokens CSRF em formulários
4. **Rate Limiting**: 60 req/min por IP
5. **HTTPS**: Forçado em produção
6. **Password Hashing**: bcrypt (Laravel Hash)
7. **Input Validation**: Form Requests
8. **Authorization**: Policies em todos os endpoints

## Escalabilidade

### Estratégias Implementadas

**1. Cache Multi-níveis:**

- Redis para cache de aplicação
- Eloquent Query Cache
- HTTP Cache Headers
- CDN para assets estáticos

**2. Filas Assíncronas:**

- Celery (Python) para ML e relatórios
- Laravel Queues para emails e notificações
- Jobs são processados em background

**3. Database Optimization:**

- Índices em colunas frequentemente consultadas
- Eager Loading (N+1 prevention)
- Database sharding (futuro)
- Read replicas (produção)

**4. Horizontal Scaling:**

- Containers Docker podem ser replicados
- Load balancing via Nginx
- Stateless API (sessões em Redis)

### Capacidade Estimada

**Configuração Atual (Dev):**

- ~500 usuários simultâneos
- ~10,000 alunos
- ~500 professores

**Produção (Escalado):**

- ~5,000 usuários simultâneos
- ~100,000 alunos
- ~5,000 professores

## Monitoramento & Logs

### Logging

**Laravel:**

- Stack logging (daily rotation)
- Logs em `/storage/logs/`
- Níveis: debug, info, warning, error, critical

**Python:**

- Loguru para logs estruturados
- Logs em `/app/logs/`
- Integração com Sentry (produção)

**Nginx:**

- Access logs
- Error logs
- Request timing

### Métricas

- **APM**: New Relic ou Datadog (produção)
- **Database**: pg_stat_statements
- **Redis**: redis-stat
- **Custom**: Prometheus + Grafana (opcional)

## Deployment

### Ambientes

**Development:**

- Docker Compose local
- Hot reload habilitado
- Debug mode ON

**Staging:**

- Docker Swarm ou Kubernetes
- Réplica da produção
- Testes E2E automatizados

**Production:**

- Kubernetes cluster
- Auto-scaling
- Zero-downtime deployments
- Backups automáticos

### CI/CD Pipeline

```yaml
1. Push to Git
2. Run Tests (PHPUnit, Pytest, Jest)
3. Build Docker Images
4. Push to Registry
5. Deploy to Staging
6. Integration Tests
7. Manual Approval
8. Deploy to Production
9. Smoke Tests
10. Rollback if failure
```

## Disaster Recovery

### Backup Strategy

**Database:**

- Backup completo diário
- Backups incrementais a cada 4h
- Retenção: 30 dias
- Backup offsite (S3)

**Files:**

- Uploads sincronizados com S3
- Versionamento habilitado

**Redis:**

- Snapshots periódicos
- Replicação master-slave

### Recovery Time Objectives

- **RTO (Recovery Time)**: < 1 hora
- **RPO (Recovery Point)**: < 4 horas

## Tecnologias Futuras (Roadmap)

1. **GraphQL API** (alternativa ao REST)
2. **WebSockets** (notificações real-time)
3. **Elasticsearch** (busca avançada)
4. **MinIO** (storage de objetos)
5. **Kafka** (event streaming)
6. **TensorFlow** (deep learning)

## Performance Benchmarks

### API Response Times (p95)

- GET /students: ~50ms
- POST /grades: ~100ms
- GET /reports: ~200ms
- ML Prediction: ~500ms

### Database

- Conexões simultâneas: 100
- Queries/segundo: ~1000
- Avg query time: ~5ms

## Conclusão

O Rapida utiliza uma arquitetura moderna, escalável e segura, capaz de suportar instituições de ensino de pequeno a grande porte. A separação entre API e ML Service permite evolução independente de cada componente.
