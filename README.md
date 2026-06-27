# Sistema de Agendamento (SaaS)

## Descrição
Um sistema completo de agendamentos e reservas baseado na web (SaaS - Software as a Service). Permite que múltiplas empresas (lojas, clínicas, barbearias, etc.) se cadastrem, gerenciem seus próprios serviços, funcionários, clientes e compromissos. Inclui suporte a pagamentos online, integração com Google Calendar, e notificações via E-mail, SMS e WhatsApp.

## Tecnologias e Frameworks
- **Backend:** PHP com Framework CodeIgniter 3
- **Banco de Dados:** MySQL / MariaDB
- **Integrações de Pagamento:** MercadoPago, Razorpay, Paystack, Mollie
- **Outras APIs:** Google Calendar, OpenAI, Ultramsg (WhatsApp SDK), PHPMailer
- **Gerenciador de Dependências:** Composer

## Principais Recursos
- **Multi-empresa (SaaS):** Gestão de planos de assinatura (Packages), controle de limites de funcionários e serviços.
- **Agendamento de Serviços:** Gestão de horários, calendário, serviços oferecidos e controle de disponibilidade.
- **Gestão de Equipe (Staff):** Perfis de funcionários com horários e serviços específicos.
- **Gestão de Clientes:** Cadastro de clientes, histórico de agendamentos e fidelização (cupons de desconto).
- **Pagamentos Online:** Checkout transparente e integrado para recebimento adiantado.
- **Notificações Automatizadas:** Lembretes de agendamento via E-mail e WhatsApp para reduzir ausências.
- **Painel Administrativo (Super Admin):** Controle total de assinantes, pagamentos de planos, relatórios e configurações do sistema.
- **Recursos Extras:** Blog integrado, relatórios financeiros, suporte a domínio personalizado pelas empresas, galerias de fotos.

## Requisitos do Sistema
- Servidor Web (Apache, Nginx, etc.)
- PHP 7.4 ou superior (Compatível com PHP 8.x, dependendo do ambiente)
- MySQL 5.7+ ou MariaDB
- Extensões PHP obrigatórias: `mysqli`, `curl`, `mbstring`, `intl`, `json`, `xml`, `zip`
- Composer (para instalar dependências de terceiros)

## Guia de Instalação Rápida
1. **Clone ou mova** os arquivos do projeto para o diretório raiz do seu servidor (`htdocs`, `www` ou `public_html`).
2. **Dependências:** Abra o terminal na raiz do projeto e execute `composer install` para baixar a pasta `vendor/`.
3. **Banco de Dados:**
   - Crie um banco de dados vazio no seu servidor MySQL.
   - Importe o arquivo `.sql` do projeto.
   - Configure as credenciais no arquivo `application/config/database.php`.
4. **Configurações Gerais:**
   - Configure a URL base e o ambiente (development/production) em `application/config/config.php` e no arquivo principal `index.php`.
5. **Permissões de Pasta:**
   - Certifique-se de que as pastas `uploads/`, `application/cache/` e `application/logs/` possuem permissões de escrita (chmod 775 ou 777).

## Estrutura de Diretórios
- `application/` - Lógica de negócios (Controllers, Models, Views).
- `assets/` - Arquivos estáticos (CSS, JS, Fontes, Imagens do layout).
- `system/` - Arquivos core do CodeIgniter 3.
- `vendor/` - Bibliotecas de terceiros gerenciadas pelo Composer.
- `uploads/` - Arquivos enviados por usuários (imagens, logos, documentos).
