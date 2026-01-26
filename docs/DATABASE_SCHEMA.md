```mermaid
erDiagram
    %% ========================================
    %% USUÁRIOS E PERFIS
    %% ========================================
    
    users ||--o| students : "pode ser"
    users ||--o| responsibles : "pode ser"
    users ||--o| teachers : "pode ser"
    
    users {
        bigint id PK
        string name
        string email UK
        string cpf UK
        string password
        enum role
        string phone
        date birth_date
        enum gender
        text address
        string city
        string state
        string zip_code
        string avatar
        boolean is_active
        timestamp last_login_at
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    students {
        bigint id PK
        bigint user_id FK
        string registration_number UK
        date enrollment_date
        enum status
        string previous_school
        text medical_info
        text special_needs
        string blood_type
        string emergency_contact_name
        string emergency_contact_phone
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    responsibles {
        bigint id PK
        bigint user_id FK
        enum relationship
        string occupation
        string workplace
        string work_phone
        boolean is_primary_contact
        boolean can_pickup_student
        boolean receives_notifications
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    teachers {
        bigint id PK
        bigint user_id FK
        string registration_number UK
        date hire_date
        enum status
        string specialization
        text qualifications
        decimal hourly_rate
        integer weekly_hours
        string department
        boolean is_coordinator
        text bio
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    %% ========================================
    %% RELACIONAMENTOS ESTUDANTE-RESPONSÁVEL
    %% ========================================
    
    students }o--o{ responsibles : "student_responsible"
    
    student_responsible {
        bigint id PK
        bigint student_id FK
        bigint responsible_id FK
        timestamps created_at
        timestamps updated_at
    }
    
    %% ========================================
    %% ESTRUTURA ACADÊMICA
    %% ========================================
    
    disciplines {
        bigint id PK
        string name
        string code UK
        text description
        integer workload_hours
        enum grade_level
        string knowledge_area
        boolean is_active
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    class_groups {
        bigint id PK
        string name
        string code UK
        integer year
        enum shift
        enum grade_level
        integer grade_number
        integer max_students
        string classroom
        bigint coordinator_id FK
        boolean is_active
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    class_groups }o--|| teachers : "coordenado por"
    
    %% ========================================
    %% MATRÍCULAS
    %% ========================================
    
    enrollments {
        bigint id PK
        bigint student_id FK
        bigint class_group_id FK
        date enrollment_date
        date withdrawal_date
        enum status
        text withdrawal_reason
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    students ||--o{ enrollments : "matriculado em"
    class_groups ||--o{ enrollments : "contém"
    
    %% ========================================
    %% DISCIPLINAS POR TURMA
    %% ========================================
    
    class_disciplines {
        bigint id PK
        bigint class_group_id FK
        bigint discipline_id FK
        bigint teacher_id FK
        integer weekly_hours
        enum day_of_week
        time start_time
        time end_time
        boolean is_active
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    class_groups ||--o{ class_disciplines : "oferece"
    disciplines ||--o{ class_disciplines : "incluída em"
    teachers ||--o{ class_disciplines : "ministra"
    
    %% ========================================
    %% EMENTAS
    %% ========================================
    
    syllabuses {
        bigint id PK
        bigint discipline_id FK
        bigint teacher_id FK
        bigint class_group_id FK
        integer year
        string title
        text objectives
        text content
        text methodology
        text assessment_criteria
        text bibliography
        text resources
        enum status
        bigint approved_by FK
        timestamp approved_at
        text approval_notes
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    disciplines ||--o{ syllabuses : "tem"
    teachers ||--o{ syllabuses : "escreve"
    class_groups ||--o{ syllabuses : "para"
    users ||--o{ syllabuses : "aprova"
    
    %% ========================================
    %% AULAS
    %% ========================================
    
    lessons {
        bigint id PK
        bigint class_discipline_id FK
        string title
        text description
        text content
        date lesson_date
        time start_time
        time end_time
        integer duration_minutes
        enum type
        text learning_objectives
        text teaching_methods
        text materials_needed
        text homework
        text teacher_notes
        enum status
        text cancellation_reason
        date rescheduled_to
        integer attendance_count
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    class_disciplines ||--o{ lessons : "tem"
    
    %% ========================================
    %% PRESENÇA EM AULAS
    %% ========================================
    
    lesson_attendances {
        bigint id PK
        bigint lesson_id FK
        bigint student_id FK
        boolean present
        enum status
        text notes
        timestamps created_at
        timestamps updated_at
    }
    
    lessons ||--o{ lesson_attendances : "registra"
    students ||--o{ lesson_attendances : "tem"
    
    %% ========================================
    %% AVALIAÇÕES E NOTAS
    %% ========================================
    
    assessments {
        bigint id PK
        bigint class_discipline_id FK
        string title
        text description
        enum type
        date assessment_date
        time start_time
        integer duration_minutes
        decimal total_points
        decimal weight
        text content_covered
        text instructions
        enum status
        boolean is_makeup
        bigint original_assessment_id FK
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    class_disciplines ||--o{ assessments : "tem"
    assessments }o--o| assessments : "segunda chamada de"
    
    grades {
        bigint id PK
        bigint assessment_id FK
        bigint student_id FK
        decimal score
        enum grade_letter
        text feedback
        boolean is_absent
        boolean needs_makeup
        date graded_at
        bigint graded_by FK
        enum status
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    assessments ||--o{ grades : "produz"
    students ||--o{ grades : "recebe"
    teachers ||--o{ grades : "lança"
    
    %% ========================================
    %% NOTAS FINAIS
    %% ========================================
    
    final_grades {
        bigint id PK
        bigint student_id FK
        bigint class_discipline_id FK
        integer year
        integer semester
        decimal average_score
        enum final_grade
        enum status
        decimal recovery_score
        decimal final_score
        integer attendance_percentage
        boolean approved_by_attendance
        text teacher_notes
        timestamps created_at
        timestamps updated_at
    }
    
    students ||--o{ final_grades : "tem"
    class_disciplines ||--o{ final_grades : "em"
    
    %% ========================================
    %% OBSERVAÇÕES, ADVERTÊNCIAS E SUSPENSÕES
    %% ========================================
    
    observations {
        bigint id PK
        bigint student_id FK
        bigint teacher_id FK
        bigint created_by FK
        enum type
        enum severity
        string title
        text description
        date observation_date
        boolean notify_parents
        boolean parents_notified
        timestamp parents_notified_at
        boolean requires_followup
        date followup_date
        text followup_notes
        enum status
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    students ||--o{ observations : "tem"
    teachers ||--o{ observations : "escreve"
    users ||--o{ observations : "cria"
    
    warnings {
        bigint id PK
        bigint student_id FK
        bigint issued_by FK
        enum type
        string reason
        text description
        date warning_date
        text disciplinary_action
        boolean parents_notified
        timestamp parents_notified_at
        boolean requires_meeting
        date meeting_date
        boolean meeting_held
        text meeting_notes
        bigint approved_by FK
        timestamp approved_at
        enum status
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    students ||--o{ warnings : "recebe"
    users ||--o{ warnings : "emite"
    users ||--o{ warnings : "aprova"
    
    suspensions {
        bigint id PK
        bigint student_id FK
        bigint warning_id FK
        bigint issued_by FK
        bigint approved_by FK
        string reason
        text description
        date start_date
        date end_date
        integer duration_days
        enum type
        text terms_for_return
        boolean parents_notified
        timestamp parents_notified_at
        date meeting_date
        text meeting_notes
        boolean student_returned
        date actual_return_date
        text return_notes
        enum status
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    students ||--o{ suspensions : "recebe"
    warnings ||--o{ suspensions : "origina"
    users ||--o{ suspensions : "emite"
    users ||--o{ suspensions : "aprova"
    
    %% ========================================
    %% EVENTOS ESCOLARES
    %% ========================================
    
    school_events {
        bigint id PK
        string title
        text description
        enum type
        date start_date
        date end_date
        time start_time
        time end_time
        boolean all_day
        string location
        text target_audience
        boolean requires_authorization
        integer max_participants
        decimal cost
        text requirements
        bigint organizer_id FK
        enum status
        date postponed_to
        text cancellation_reason
        boolean notify_all
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    users ||--o{ school_events : "organiza"
    
    class_events {
        bigint id PK
        bigint school_event_id FK
        bigint class_group_id FK
        boolean is_mandatory
        timestamps created_at
        timestamps updated_at
    }
    
    school_events ||--o{ class_events : "direcionado a"
    class_groups ||--o{ class_events : "recebe"
    
    event_participants {
        bigint id PK
        bigint school_event_id FK
        bigint student_id FK
        enum status
        boolean authorization_received
        date authorization_date
        bigint authorized_by FK
        boolean payment_required
        boolean payment_received
        date payment_date
        text notes
        timestamps created_at
        timestamps updated_at
    }
    
    school_events ||--o{ event_participants : "tem participantes"
    students ||--o{ event_participants : "participa"
    responsibles ||--o{ event_participants : "autoriza"
    
    %% ========================================
    %% REUNIÕES DE PAIS
    %% ========================================
    
    parent_meetings {
        bigint id PK
        bigint school_event_id FK
        bigint student_id FK
        bigint teacher_id FK
        date meeting_date
        time meeting_time
        string location
        text purpose
        enum type
        text agenda
        text notes
        boolean parents_confirmed
        timestamp parents_confirmed_at
        boolean meeting_held
        text meeting_summary
        text action_items
        date followup_date
        enum status
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    school_events ||--o{ parent_meetings : "pode ser"
    students ||--o{ parent_meetings : "sobre"
    teachers ||--o{ parent_meetings : "conduz"
    
    %% ========================================
    %% FÓRUM DE PROFESSORES
    %% ========================================
    
    forum_categories {
        bigint id PK
        string name
        string slug UK
        text description
        string icon
        integer sort_order
        boolean is_active
        timestamps created_at
        timestamps updated_at
    }
    
    forum_topics {
        bigint id PK
        bigint category_id FK
        bigint user_id FK
        string title
        text content
        enum type
        boolean is_pinned
        boolean is_locked
        boolean is_resolved
        bigint best_answer_id FK
        integer views_count
        integer replies_count
        timestamp last_activity_at
        bigint last_post_user_id FK
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    forum_categories ||--o{ forum_topics : "contém"
    users ||--o{ forum_topics : "cria"
    users ||--o{ forum_topics : "última atividade"
    
    forum_posts {
        bigint id PK
        bigint topic_id FK
        bigint user_id FK
        bigint parent_id FK
        text content
        boolean is_solution
        integer likes_count
        boolean is_edited
        timestamp edited_at
        timestamps created_at
        timestamps updated_at
        timestamp deleted_at
    }
    
    forum_topics ||--o{ forum_posts : "tem respostas"
    forum_posts }o--|| forum_posts : "responde a"
    users ||--o{ forum_posts : "escreve"
    forum_topics }o--o| forum_posts : "melhor resposta"
    
    forum_post_likes {
        bigint id PK
        bigint post_id FK
        bigint user_id FK
        timestamps created_at
        timestamps updated_at
    }
    
    forum_posts ||--o{ forum_post_likes : "recebe curtidas"
    users ||--o{ forum_post_likes : "curte"
    
    forum_tags {
        bigint id PK
        string name
        string slug UK
        string color
        timestamps created_at
        timestamps updated_at
    }
    
    forum_topic_tag {
        bigint id PK
        bigint topic_id FK
        bigint tag_id FK
        timestamps created_at
        timestamps updated_at
    }
    
    forum_topics }o--o{ forum_tags : "forum_topic_tag"
    
    forum_topic_followers {
        bigint id PK
        bigint topic_id FK
        bigint user_id FK
        boolean notify_on_reply
        timestamps created_at
        timestamps updated_at
    }
    
    forum_topics ||--o{ forum_topic_followers : "seguido por"
    users ||--o{ forum_topic_followers : "segue"
```

## Índices Importantes

### Performance Crítica

- `users`: (email), (cpf), (role, is_active)
- `students`: (registration_number), (status)
- `enrollments`: (student_id, class_group_id, status)
- `grades`: (student_id), (assessment_id), (status)
- `lessons`: (class_discipline_id, lesson_date)
- `assessments`: (class_discipline_id, assessment_date)
- `observations`: (student_id, observation_date, status)

### Constraints Únicos

- `users`: email, cpf
- `students`: registration_number
- `teachers`: registration_number
- `disciplines`: code
- `class_groups`: code
- `enrollments`: (student_id, class_group_id, status)
- `class_disciplines`: (class_group_id, discipline_id, is_active)
- `grades`: (assessment_id, student_id)
- `final_grades`: (student_id, class_discipline_id, year, semester)

## Regras de Negócio no Banco

1. **Soft Deletes**: Todas as tabelas principais usam deleted_at
2. **Timestamps**: created_at e updated_at automáticos
3. **Cascata**: Deletes em cadeia onde apropriado
4. **Restrições**: Prevent deletes em registros referenciados
5. **Enums**: Validação de valores no banco
6. **Defaults**: Valores padrão para booleans e status
