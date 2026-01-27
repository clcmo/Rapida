# API REST Documentation - Rapida

## Base URL

```bash
http://localhost/api/v1
```

## Autenticação

Todas as rotas (exceto login e registro) requerem autenticação via JWT Token.

### Headers Necessários

```bash
Authorization: Bearer {token}
Content-Type: application/json
Accept: application/json
```

---

## 🔐 Autenticação

### POST /auth/register

Registrar novo usuário

**Body:**

```json
{
  "name": "João Silva",
  "email": "joao@example.com",
  "cpf": "123.456.789-00",
  "password": "senha123",
  "password_confirmation": "senha123",
  "role": "student",
  "phone": "(11) 98765-4321",
  "birth_date": "2010-05-15"
}
```

**Response:** `201 Created`

```json
{
  "user": { ... },
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "expires_in": 3600
}
```

---

### POST /auth/login

Login de usuário

**Body:**

```json
{
  "email": "joao@example.com",
  "password": "senha123"
}
```

**Response:** `200 OK`

```json
{
  "user": {
    "id": 1,
    "name": "João Silva",
    "email": "joao@example.com",
    "role": "student"
  },
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "expires_in": 3600
}
```

---

### POST /auth/logout

Logout (invalida o token)

**Response:** `200 OK`

---

### POST /auth/refresh

Renovar token de acesso

**Response:** `200 OK`

```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "expires_in": 3600
}
```

---

### GET /auth/me

Obter dados do usuário autenticado

**Response:** `200 OK`

```json
{
  "id": 1,
  "name": "João Silva",
  "email": "joao@example.com",
  "role": "student",
  "student": { ... }
}
```

---

## 👨‍🎓 Alunos

### GET /students

Listar todos os alunos (paginado)

**Query Params:**

- `page` (int): Página atual
- `per_page` (int): Itens por página (padrão: 15)
- `status` (string): Filtrar por status
- `search` (string): Buscar por nome ou matrícula

**Response:** `200 OK`

```json
{
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "registration_number": "2024001",
      "enrollment_date": "2024-02-01",
      "status": "active",
      "user": { ... }
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 50
  }
}
```

---

### GET /students/{id}

Obter detalhes de um aluno

**Response:** `200 OK`

```json
{
  "id": 1,
  "user": { ... },
  "registration_number": "2024001",
  "enrollment_date": "2024-02-01",
  "status": "active",
  "enrollments": [...],
  "responsibles": [...]
}
```

---

### POST /students

Criar novo aluno

**Body:**

```json
{
  "user_id": 1,
  "registration_number": "2024001",
  "enrollment_date": "2024-02-01",
  "medical_info": "Nenhuma restrição",
  "blood_type": "O+"
}
```

**Response:** `201 Created`

---

### PUT /students/{id}

Atualizar aluno

**Response:** `200 OK`

---

### DELETE /students/{id}

Deletar aluno (soft delete)

**Response:** `204 No Content`

---

## 👨‍👩‍👧 Responsáveis

### GET /responsibles

Listar responsáveis

### POST /responsibles

Criar responsável

**Body:**

```json
{
  "user_id": 2,
  "relationship": "mother",
  "occupation": "Médica",
  "is_primary_contact": true,
  "can_pickup_student": true
}
```

### POST /responsibles/{id}/students/{student_id}

Vincular responsável a um aluno

---

## 👨‍🏫 Professores

### GET /teachers

Listar professores

### GET /teachers/{id}

Obter detalhes de um professor

### POST /teachers

Criar professor

**Body:**

```json
{
  "user_id": 3,
  "registration_number": "PROF2024001",
  "hire_date": "2024-01-15",
  "specialization": "Matemática",
  "qualifications": ["Mestrado em Matemática Aplicada"],
  "hourly_rate": 85.50,
  "weekly_hours": 40
}
```

---

## 📚 Disciplinas

### GET /disciplines

Listar disciplinas

### GET /disciplines/{id}

Obter detalhes de uma disciplina

### POST /disciplines

Criar disciplina

**Body:**

```json
{
  "name": "Matemática",
  "code": "MAT101",
  "description": "Matemática básica para o ensino fundamental",
  "workload_hours": 80,
  "grade_level": "elementary_1",
  "knowledge_area": "Exatas"
}
```

---

## 🏫 Turmas

### GET /class-groups

Listar turmas

**Query Params:**

- `year` (int): Filtrar por ano letivo
- `grade_level` (string): Filtrar por nível
- `shift` (string): Filtrar por turno

### GET /class-groups/{id}

Obter detalhes de uma turma

**Response:** `200 OK`

```json
{
  "id": 1,
  "name": "3º Ano A",
  "code": "3A-2024",
  "year": 2024,
  "shift": "morning",
  "grade_level": "elementary_1",
  "grade_number": 3,
  "max_students": 35,
  "classroom": "Sala 201",
  "enrollments_count": 32,
  "disciplines": [...]
}
```

### POST /class-groups

Criar turma

---

## 📝 Matrículas

### GET /enrollments

Listar matrículas

### POST /enrollments

Matricular aluno em uma turma

**Body:**

```json
{
  "student_id": 1,
  "class_group_id": 1,
  "enrollment_date": "2024-02-01",
  "status": "active"
}
```

### PUT /enrollments/{id}/withdraw

Cancelar matrícula

**Body:**

```json
{
  "withdrawal_date": "2024-11-30",
  "withdrawal_reason": "Transferência para outra escola"
}
```

---

## 📖 Ementas

### GET /syllabuses

Listar ementas

**Query Params:**

- `year` (int): Ano letivo
- `status` (string): Status da ementa
- `discipline_id` (int): Filtrar por disciplina
- `teacher_id` (int): Filtrar por professor

### GET /syllabuses/{id}

Obter detalhes de uma ementa

### POST /syllabuses

Criar ementa

**Body:**

```json
{
  "discipline_id": 1,
  "teacher_id": 1,
  "class_group_id": 1,
  "year": 2024,
  "title": "Ementa de Matemática - 3º Ano",
  "objectives": "Desenvolver raciocínio lógico...",
  "content": "1. Números naturais\n2. Operações básicas...",
  "methodology": "Aulas expositivas e práticas",
  "assessment_criteria": "Provas, trabalhos e participação",
  "bibliography": ["Livro Didático XYZ"],
  "status": "draft"
}
```

### PUT /syllabuses/{id}/submit

Enviar ementa para aprovação

### PUT /syllabuses/{id}/approve

Aprovar ementa (coordenador/diretor)

**Body:**

```json
{
  "approval_notes": "Ementa aprovada sem alterações"
}
```

### PUT /syllabuses/{id}/reject

Rejeitar ementa

**Body:**

```json
{
  "approval_notes": "Necessário detalhar mais os objetivos"
}
```

---

## 📅 Aulas

### GET /lessons

Listar aulas

**Query Params:**

- `class_discipline_id` (int): Filtrar por disciplina/turma
- `lesson_date` (date): Filtrar por data
- `status` (string): Filtrar por status

### GET /lessons/{id}

Obter detalhes de uma aula

### POST /lessons

Criar aula

**Body:**

```json
{
  "class_discipline_id": 1,
  "title": "Introdução aos Números Naturais",
  "description": "Conceitos básicos de números naturais",
  "lesson_date": "2024-03-15",
  "start_time": "08:00",
  "end_time": "09:40",
  "duration_minutes": 100,
  "type": "theory",
  "learning_objectives": "Compreender o conceito de número natural",
  "homework": "Exercícios da página 25"
}
```

### PUT /lessons/{id}

Atualizar aula

### POST /lessons/{id}/attendance

Registrar presença

**Body:**

```json
{
  "attendances": [
    {
      "student_id": 1,
      "status": "present"
    },
    {
      "student_id": 2,
      "status": "absent"
    }
  ]
}
```

---

## 📊 Avaliações

### GET /assessments

Listar avaliações

### POST /assessments

Criar avaliação

**Body:**

```json
{
  "class_discipline_id": 1,
  "title": "Prova Bimestral",
  "type": "exam",
  "assessment_date": "2024-04-20",
  "start_time": "08:00",
  "duration_minutes": 120,
  "total_points": 10.0,
  "weight": 4.0,
  "content_covered": "Capítulos 1 a 5"
}
```

---

## 📈 Notas

### GET /grades

Listar notas

**Query Params:**

- `student_id` (int): Filtrar por aluno
- `assessment_id` (int): Filtrar por avaliação
- `class_discipline_id` (int): Filtrar por disciplina

### POST /grades

Lançar notas

**Body:**

```json
{
  "assessment_id": 1,
  "grades": [
    {
      "student_id": 1,
      "score": 8.5,
      "feedback": "Bom desempenho"
    },
    {
      "student_id": 2,
      "score": 7.0,
      "feedback": "Precisa revisar conceitos básicos"
    }
  ]
}
```

### GET /students/{id}/report-card

Obter boletim do aluno

**Query Params:**

- `year` (int): Ano letivo
- `semester` (int): Semestre (opcional)

**Response:** `200 OK`

```json
{
  "student": { ... },
  "year": 2024,
  "semester": 1,
  "disciplines": [
    {
      "discipline": { ... },
      "teacher": { ... },
      "assessments": [...],
      "average_score": 8.2,
      "final_grade": "B",
      "status": "approved"
    }
  ]
}
```

---

## 📝 Observações

### GET /observations

Listar observações

### POST /observations

Criar observação

**Body:**

```json
{
  "student_id": 1,
  "type": "behavioral",
  "severity": "attention_needed",
  "title": "Comportamento em sala",
  "description": "Aluno conversando durante a aula",
  "observation_date": "2024-03-10",
  "notify_parents": true,
  "requires_followup": true
}
```

---

## ⚠️ Advertências

### GET /warnings

Listar advertências

### POST /warnings

Criar advertência

**Body:**

```json
{
  "student_id": 1,
  "type": "moderate",
  "reason": "Desrespeito ao professor",
  "description": "Aluno usou linguagem inadequada",
  "warning_date": "2024-03-12",
  "requires_meeting": true,
  "parents_notified": false
}
```

---

## 🚫 Suspensões

### GET /suspensions

Listar suspensões

### POST /suspensions

Criar suspensão

**Body:**

```json
{
  "student_id": 1,
  "warning_id": 3,
  "reason": "Agressão física",
  "description": "Aluno agrediu colega durante o intervalo",
  "start_date": "2024-03-15",
  "end_date": "2024-03-17",
  "duration_days": 3,
  "type": "temporary"
}
```

### PUT /suspensions/{id}/approve

Aprovar suspensão (diretor)

---

## 📅 Eventos Escolares

### GET /school-events

Listar eventos

**Query Params:**

- `type` (string): Filtrar por tipo
- `start_date` (date): Data inicial
- `end_date` (date): Data final

### POST /school-events

Criar evento

**Body:**

```json
{
  "title": "Festa Junina 2024",
  "type": "cultural_event",
  "start_date": "2024-06-22",
  "end_date": "2024-06-22",
  "start_time": "14:00",
  "end_time": "18:00",
  "location": "Pátio da escola",
  "requires_authorization": false,
  "cost": 0
}
```

### POST /school-events/{id}/classes

Associar evento a turmas

**Body:**

```json
{
  "class_group_ids": [1, 2, 3],
  "is_mandatory": true
}
```

---

## 💬 Fórum de Professores

### GET /forum/categories

Listar categorias

### GET /forum/topics

Listar tópicos

**Query Params:**

- `category_id` (int): Filtrar por categoria
- `type` (string): Filtrar por tipo
- `is_resolved` (bool): Apenas resolvidos/não resolvidos

### POST /forum/topics

Criar tópico

**Body:**

```json
{
  "category_id": 1,
  "title": "Como lidar com alunos desmotivados?",
  "content": "Tenho alguns alunos que parecem desmotivados...",
  "type": "question",
  "tags": ["motivação", "didática"]
}
```

### POST /forum/topics/{id}/posts

Responder tópico

**Body:**

```json
{
  "content": "Uma estratégia que funciona bem é..."
}
```

### POST /forum/posts/{id}/like

Curtir post

### PUT /forum/topics/{id}/mark-solution/{post_id}

Marcar resposta como solução

---

## 📊 Relatórios e Analytics (ML Service)

### GET /ml/student/{id}/performance-prediction

Predição de desempenho futuro

**Response:** `200 OK`

```json
{
  "student_id": 1,
  "predictions": [
    {
      "discipline": "Matemática",
      "predicted_grade": 7.8,
      "confidence": 0.85,
      "risk_level": "low"
    }
  ],
  "recommendations": [
    "Manter acompanhamento regular",
    "Reforçar conceitos de geometria"
  ]
}
```

---

### GET /ml/student/{id}/dropout-risk

Análise de risco de evasão

**Response:** `200 OK`

```json
{
  "student_id": 1,
  "dropout_risk": "low",
  "risk_score": 0.15,
  "contributing_factors": [
    {
      "factor": "attendance",
      "impact": "low",
      "current_value": "95%"
    }
  ],
  "interventions": [
    "Continuar monitoramento regular"
  ]
}
```

---

### POST /ml/reports/class/{id}/performance

Gerar relatório de desempenho da turma

**Response:** `200 OK`

```json
{
  "report_id": "uuid-here",
  "status": "processing",
  "estimated_completion": "2024-03-15T10:30:00Z"
}
```

---

### GET /ml/reports/{id}/download

Baixar relatório gerado (PDF)

**Response:** `200 OK` (Binary PDF)

---

## 📄 Códigos de Status HTTP

- `200 OK` - Requisição bem-sucedida
- `201 Created` - Recurso criado com sucesso
- `204 No Content` - Requisição bem-sucedida sem conteúdo
- `400 Bad Request` - Dados inválidos
- `401 Unauthorized` - Não autenticado
- `403 Forbidden` - Sem permissão
- `404 Not Found` - Recurso não encontrado
- `422 Unprocessable Entity` - Erro de validação
- `500 Internal Server Error` - Erro no servidor

---

## 🔒 Permissões por Role

| Recurso | Student | Responsible | Teacher | Coordinator | Director |
|---------|---------|-------------|---------|-------------|----------|
| Ver notas próprias | ✅ | ✅ | ❌ | ✅ | ✅ |
| Ver notas de outros | ❌ | ❌ (filhos) | ✅ (suas turmas) | ✅ | ✅ |
| Lançar notas | ❌ | ❌ | ✅ | ❌ | ❌ |
| Criar disciplinas | ❌ | ❌ | ❌ | ✅ | ✅ |
| Aprovar ementas | ❌ | ❌ | ❌ | ✅ | ✅ |
| Criar eventos | ❌ | ❌ | ✅ | ✅ | ✅ |
| Fórum | ❌ | ❌ | ✅ | ✅ | ✅ |
| Relatórios ML | ❌ | ❌ (limitado) | ✅ | ✅ | ✅ |
| Advertências | ❌ | ❌ (visualizar) | ✅ (criar) | ✅ | ✅ |
| Suspensões | ❌ | ❌ (visualizar) | ✅ (sugerir) | ✅ (criar) | ✅ (aprovar) |

---

## 📚 Paginação

Todas as listagens retornam dados paginados:

```json
{
  "data": [...],
  "links": {
    "first": "http://localhost/api/v1/students?page=1",
    "last": "http://localhost/api/v1/students?page=5",
    "prev": null,
    "next": "http://localhost/api/v1/students?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 5,
    "per_page": 15,
    "to": 15,
    "total": 73
  }
}
```

---

## 🔍 Filtros e Buscas

A maioria dos endpoints suporta parâmetros de busca:

```bash
GET /students?search=João&status=active&page=1&per_page=20
GET /assessments?class_discipline_id=5&type=exam&assessment_date[gte]=2024-03-01
```

---

## 🚀 Rate Limiting

- Limite: 60 requisições por minuto por IP
- Header de resposta: `X-RateLimit-Remaining`

---

## 📝 Notas

- Todas as datas devem estar no formato ISO 8601: `YYYY-MM-DD`
- Horários no formato: `HH:MM`
- Timestamps no formato: `YYYY-MM-DDTHH:MM:SSZ`
