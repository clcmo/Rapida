# 📚 Rapida - Índice da Documentação

Bem-vindo à documentação completa do **Rapida** - Sistema Educacional com Machine Learning!

## 🎯 Por Onde Começar?

### Se você é novo no projeto

1. Leia o [**Resumo Executivo**](SUMMARY.md) - Visão geral do projeto
2. Consulte o [**README**](README.md) - Introdução e contexto
3. Siga o [**Guia de Instalação**](INSTALLATION.md) - Setup do ambiente

### Se você vai desenvolver

1. Estude a [**Arquitetura**](ARCHITECTURE.md) - Como o sistema funciona
2. Consulte o [**Schema do Banco**](DATABASE_SCHEMA.md) - Estrutura de dados
3. Use a [**Documentação da API**](API_DOC.md) - Referência de endpoints

## 📖 Documentos Disponíveis

### 1. [SUMMARY.md](SUMMARY.md)

**Resumo Executivo do Projeto**

- Visão geral técnica e de negócio
- Stack tecnológica completa
- Funcionalidades por perfil de usuário
- Estimativas de custo e equipe
- Status e roadmap do projeto

**Ideal para**: Stakeholders, gestores, investidores

---

### 2. [README.md](README.md)

**Introdução ao Projeto**

- O que é o rapida
- Principais funcionalidades
- Arquitetura em alto nível
- Stack tecnológica resumida
- Como executar (quick start)

**Ideal para**: Novos desenvolvedores, overview rápido

---

### 3. [INSTALLATION.md](INSTALLATION.md)

**Guia Completo de Instalação**

- Pré-requisitos detalhados
- Instalação passo-a-passo
- Configuração de cada serviço
- Comandos úteis do Docker
- Solução de problemas comuns
- Populando com dados de teste

**Ideal para**: Desenvolvedores fazendo setup inicial

---

### 4. [ARCHITECTURE.md](ARCHITECTURE.md)

**Documentação Arquitetural**

- Visão detalhada dos componentes
- Padrões arquiteturais utilizados
- Fluxo de dados entre serviços
- Segurança e autenticação
- Estratégias de escalabilidade
- Performance e benchmarks
- Disaster recovery

**Ideal para**: Arquitetos, desenvolvedores sênior, auditores técnicos

---

### 5. [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md)

**Schema do Banco de Dados**

- Diagrama ER completo em Mermaid
- Descrição de todas as tabelas
- Relacionamentos entre entidades
- Índices e constraints
- Regras de negócio no banco

**Ideal para**: DBAs, backend developers, analistas de dados

---

### 6. [API_DOC.md](API_DOC.md)

**Referência Completa da API REST**

- Todos os endpoints disponíveis
- Request/Response examples
- Códigos de status HTTP
- Autenticação e autorização
- Permissões por role
- Paginação e filtros
- Rate limiting

**Ideal para**: Frontend developers, integradores, QA testers

---

## 🗂️ Estrutura de Pastas

```
rapida/
├── 📄 README.md                    # Introdução
├── 📄 EXECUTIVE_SUMMARY.md         # Resumo executivo
├── 📄 INSTALLATION.md              # Guia de instalação
├── 📄 ARCHITECTURE.md              # Documentação arquitetural
├── 📄 DATABASE_SCHEMA.md           # Schema do banco
├── 📄 API_DOCUMENTATION.md         # Referência da API
├── 📄 docker-compose.yml           # Orquestração Docker
│
├── 📁 docker/                      # Dockerfiles e configs
│   ├── php/                        # Dockerfile Laravel
│   ├── python/                     # Dockerfile ML Service
│   └── nginx/                      # Configuração Nginx
│
├── 📁 backend-api/                 # Laravel API
│   ├── app/
│   ├── database/
│   │   └── migrations/             # 12 migrations completas
│   ├── routes/
│   └── .env.example
│
├── 📁 ml-service/                  # Python ML Service
│   ├── app/
│   │   ├── ml/                     # Modelos de ML
│   │   ├── reports/                # Geradores de PDF
│   │   └── core/                   # Configurações
│   └── requirements.txt
│
└── 📁 mobile-app/                  # React Native (a implementar)
    └── src/
```

## 🚀 Quick Start

### 1. Clone e Configure

```bash
git clone <repo-url>
cd rapida
cp backend-api/.env.example backend-api/.env
cp ml-service/.env.example ml-service/.env
```

### 2. Inicie os Serviços

```bash
docker-compose up -d
```

### 3. Execute Migrations

```bash
docker-compose exec api php artisan migrate
docker-compose exec api php artisan db:seed
```

### 4. Acesse

- API: <http://localhost/api/v1/health>
- ML Service: <http://localhost/ml/health>
- PgAdmin: <http://localhost:5050>

## 📋 Checklist de Implementação

### ✅ Concluído

- [x] Arquitetura completa documentada
- [x] Banco de dados modelado (28 tabelas)
- [x] Docker Compose configurado
- [x] 12 Migrations Laravel prontas
- [x] Estrutura do ML Service
- [x] Modelos de ML base implementados
- [x] Gerador de relatórios PDF
- [x] Documentação técnica completa

### ⏳ Em Desenvolvimento

- [ ] Controllers Laravel completos
- [ ] Services e Repositories
- [ ] API Endpoints implementados
- [ ] Testes unitários e integração
- [ ] App React Native
- [ ] Integração API ↔ App

### 📋 Planejado

- [ ] WebSockets (real-time)
- [ ] GraphQL API
- [ ] Deep Learning models
- [ ] Deploy Kubernetes
- [ ] CI/CD pipeline
- [ ] Monitoramento (Prometheus)

## 🎓 Recursos de Aprendizado

### Para Entender Laravel

- [Documentação Oficial Laravel](https://laravel.com/docs)
- [Laracasts](https://laracasts.com)

### Para Entender FastAPI

- [Documentação Oficial FastAPI](https://fastapi.tiangolo.com)
- [Tutorial FastAPI](https://fastapi.tiangolo.com/tutorial/)

### Para Entender Machine Learning

- [Scikit-learn](https://scikit-learn.org/stable/)
- [Pandas](https://pandas.pydata.org/docs/)

### Para Entender React Native

- [Documentação React Native](https://reactnative.dev/docs/getting-started)
- [Expo Docs](https://docs.expo.dev/)

## 🔍 Como Navegar Este Projeto

### Você quer entender

**...o negócio e funcionalidades?**
→ [SUMMARY.md](SUMMARY.md)

**...como instalar e rodar?**
→ [INSTALLATION.md](INSTALLATION.md)

**...como o sistema funciona internamente?**
→ [ARCHITECTURE.md](ARCHITECTURE.md)

**...como os dados estão estruturados?**
→ [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md)

**...como consumir a API?**
→ [API_DOC.md](API_DOC.md)

**...onde está o código de ML?**
→ `ml-service/app/ml/predictions.py`

**...onde estão as migrations?**
→ `backend-api/database/migrations/`

**...como gerar relatórios?**
→ `ml-service/app/reports/generators.py`

## 💡 Dicas Importantes

1. **Sempre leia a documentação antes de codificar**
2. **Use o Docker Compose para desenvolvimento**
3. **Siga os padrões estabelecidos no código**
4. **Documente suas alterações**
5. **Escreva testes para novas funcionalidades**

## 🤝 Contribuindo

Para contribuir com o projeto:

1. Fork o repositório
2. Crie uma branch: `git checkout -b feature/nova-funcionalidade`
3. Commit suas mudanças: `git commit -m 'Adiciona nova funcionalidade'`
4. Push para a branch: `git push origin feature/nova-funcionalidade`
5. Abra um Pull Request

## 📞 Suporte

- 📧 Email: <suporte@rapida.com>
- 🐛 Issues: GitHub Issues
- 💬 Discussões: GitHub Discussions

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo LICENSE para detalhes.

---

**Última Atualização**: Janeiro 2026  
**Versão da Documentação**: 1.0  
**Mantenedores**: Equipe rapida

---

## 🎯 Próximos Passos Sugeridos

Se você acabou de receber este projeto:

1. ✅ Leia este INDEX.md completo
2. ✅ Leia o EXECUTIVE_SUMMARY.md para contexto
3. ✅ Siga o INSTALLATION.md para configurar
4. ✅ Explore o DATABASE_SCHEMA.md para entender os dados
5. ✅ Consulte o API_DOCUMENTATION.md para ver os endpoints
6. ✅ Leia o ARCHITECTURE.md para profundidade técnica
7. 🚀 Comece a implementar!

**Boa sorte com o desenvolvimento! 🚀**
