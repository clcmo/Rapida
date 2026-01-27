# 🚀 Guia de Instalação - Rapida

Este guia irá te ajudar a configurar o ambiente de desenvolvimento do rapida.

## 📋 Pré-requisitos

Certifique-se de ter instalado:

- **Docker** (versão 20.10 ou superior)
- **Docker Compose** (versão 2.0 ou superior)
- **Git**
- **Node.js 18+** (para o app mobile)
- **npm** ou **yarn**

## 🔧 Instalação Passo a Passo

### 1. Clone o Repositório

```bash
git clone https://github.com/seu-usuario/rapida.git
cd rapida
```

### 2. Configure as Variáveis de Ambiente

#### Backend API (Laravel)

```bash
cd backend-api
cp .env.example .env
```

Edite o arquivo `.env` e ajuste as configurações conforme necessário.

#### ML Service (Python)

```bash
cd ../ml-service
cp .env.example .env
```

### 3. Inicie os Containers Docker

Na raiz do projeto:

```bash
docker-compose up -d
```

Aguarde todos os containers iniciarem. Você pode acompanhar os logs com:

```bash
docker-compose logs -f
```

### 4. Configure o Backend Laravel

#### Gere a chave da aplicação:

```bash
docker-compose exec api php artisan key:generate
```

#### Gere a chave JWT:

```bash
docker-compose exec api php artisan jwt:secret
```

#### Execute as migrations:

```bash
docker-compose exec api php artisan migrate
```

#### Popule o banco com dados de exemplo (opcional):

```bash
docker-compose exec api php artisan db:seed
```

### 5. Verifique os Serviços

Acesse os seguintes URLs para verificar se tudo está funcionando:

- **API Laravel**: http://localhost/api/v1/health
- **ML Service**: http://localhost/ml/health
- **PgAdmin**: http://localhost:5050
  - Email: admin@rapida.com
  - Senha: admin123
- **MailHog (Email)**: http://localhost:8025
- **Documentação da API**: http://localhost/api/documentation

### 6. Configure o App Mobile (React Native)

```bash
cd mobile-app
npm install
```

ou

```bash
yarn install
```

#### Configure as variáveis de ambiente:

Crie um arquivo `.env` na pasta `mobile-app`:

```env
API_URL=http://localhost/api/v1
```

#### Inicie o Expo:

```bash
npx expo start
```

Você pode executar o app em:
- **Android**: Pressione `a`
- **iOS**: Pressione `i` (requer macOS)
- **Web**: Pressione `w`

## 🧪 Executando Testes

### Backend (Laravel)

```bash
docker-compose exec api php artisan test
```

### ML Service (Python)

```bash
docker-compose exec ml-service pytest
```

### Frontend (React Native)

```bash
cd mobile-app
npm test
```

## 📦 Comandos Úteis

### Parar todos os containers:

```bash
docker-compose down
```

### Parar e remover volumes (CUIDADO: apaga o banco de dados):

```bash
docker-compose down -v
```

### Reconstruir containers:

```bash
docker-compose up -d --build
```

### Acessar o shell do container da API:

```bash
docker-compose exec api bash
```

### Acessar o shell do container do ML Service:

```bash
docker-compose exec ml-service bash
```

### Ver logs de um serviço específico:

```bash
docker-compose logs -f api
docker-compose logs -f ml-service
```

### Executar comandos Artisan:

```bash
docker-compose exec api php artisan [comando]
```

Exemplos:
```bash
docker-compose exec api php artisan route:list
docker-compose exec api php artisan make:controller NomeController
docker-compose exec api php artisan migrate:fresh --seed
```

### Limpar cache do Laravel:

```bash
docker-compose exec api php artisan cache:clear
docker-compose exec api php artisan config:clear
docker-compose exec api php artisan route:clear
docker-compose exec api php artisan view:clear
```

## 🗄️ Gerenciamento do Banco de Dados

### Backup do banco de dados:

```bash
docker-compose exec postgres pg_dump -U rapida_user rapida > backup.sql
```

### Restaurar backup:

```bash
docker-compose exec -T postgres psql -U rapida_user rapida < backup.sql
```

### Acessar o PostgreSQL via linha de comando:

```bash
docker-compose exec postgres psql -U rapida_user -d rapida
```

## 🎨 Populando com Dados de Teste

O sistema vem com seeders para popular o banco com dados de exemplo:

```bash
docker-compose exec api php artisan db:seed --class=DemoDataSeeder
```

Isso criará:
- 5 usuários administradores
- 10 professores
- 50 alunos
- 20 responsáveis
- 10 turmas
- 15 disciplinas
- Matrículas, notas e eventos de exemplo

## 🔑 Usuários Padrão (após seed)

### Diretor
- Email: diretor@rapida.com
- Senha: password123

### Coordenador
- Email: coordenador@rapida.com
- Senha: password123

### Professor
- Email: professor@rapida.com
- Senha: password123

### Aluno
- Email: aluno@rapida.com
- Senha: password123

### Responsável
- Email: responsavel@rapida.com
- Senha: password123

## 🐛 Solução de Problemas

### Porta já em uso

Se você receber erro de porta já em uso, edite o `docker-compose.yml` e altere as portas mapeadas.

### Permissões no Linux

Se tiver problemas de permissão no Linux:

```bash
sudo chown -R $USER:$USER .
```

### Containers não iniciam

Verifique os logs:

```bash
docker-compose logs [nome-do-servico]
```

### Erro de conexão com banco de dados

Certifique-se de que o container do PostgreSQL está rodando:

```bash
docker-compose ps
```

Se necessário, reinicie o container:

```bash
docker-compose restart postgres
```

### Cache do Composer/npm

Limpe o cache e reinstale as dependências:

```bash
# Laravel
docker-compose exec api composer clear-cache
docker-compose exec api composer install

# React Native
cd mobile-app
rm -rf node_modules package-lock.json
npm install
```

## 📱 Desenvolvimento Mobile

### Expo Go

Para testar no dispositivo físico, instale o app Expo Go:

- [Android](https://play.google.com/store/apps/details?id=host.exp.exponent)
- [iOS](https://apps.apple.com/app/expo-go/id982107779)

Escaneie o QR code mostrado no terminal após executar `npx expo start`.

### Atualizar API URL para desenvolvimento mobile

Se estiver testando em dispositivo físico, você precisa usar o IP da sua máquina ao invés de `localhost`.

No arquivo `mobile-app/.env`:

```env
API_URL=http://192.168.1.100/api/v1
```

Substitua `192.168.1.100` pelo IP da sua máquina.

Para descobrir seu IP:

**Linux/Mac:**
```bash
ifconfig | grep "inet "
```

**Windows:**
```bash
ipconfig
```

## 🔄 Atualizações e Manutenção

### Atualizar dependências do Laravel:

```bash
docker-compose exec api composer update
```

### Atualizar dependências do Python:

```bash
docker-compose exec ml-service pip install -r requirements.txt --upgrade
```

### Atualizar dependências do React Native:

```bash
cd mobile-app
npm update
```

## 📚 Documentação Adicional

- [Documentação da API](./API_DOCUMENTATION.md)
- [Arquitetura do Sistema](./ARCHITECTURE.md)
- [Guia de Contribuição](./CONTRIBUTING.md)

## 💬 Suporte

Para questões e suporte:

- Abra uma issue no GitHub
- Entre em contato: suporte@rapida.com

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](./LICENSE) para mais detalhes.