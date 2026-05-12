# Atividade: CodeIgniter 4 - Sistema de Autenticação

[cite_start]Projeto prático para a disciplina de **Back-end Frameworks** (3º Semestre - ADS) focado na implementação de autenticação nativa (Sessions + Filters)[cite: 3, 4, 6].

## 🛠️ Implementações Realizadas
- [cite_start]**Model (`UserModel.php`):** Gerenciamento da tabela `usuarios` no banco `academico_net`[cite: 71, 125].
- [cite_start]**Filtro de Autenticação (`AuthFilter.php`):** Proteção de rotas para usuários não logados[cite: 54, 67, 84].
- [cite_start]**Controller (`AuthController.php`):** Lógica de cadastro com `password_hash`, login com `password_verify` e logout[cite: 24, 64].
- [cite_start]**Views:** Telas de Login, Cadastro e Feed utilizando Mensagens Flash[cite: 58, 73, 76].

## ⚙️ Configuração
1. [cite_start]Configure o banco de dados `academico_net` no arquivo `.env`[cite: 125].
2. Certifique-se de que a tabela `usuarios` existe:
```sql
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);