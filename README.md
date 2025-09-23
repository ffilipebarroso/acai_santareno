Açaí Santareno - Sistema de Pedidos

Um sistema simples e eficiente para gerenciar pedidos de açaí e acompanhamentos.








Funcionalidades

    - Fazer pedidos de açaí, tapioca e farinha d'água
    - Registrar quantidades e data de retirada

Tecnologias Utilizadas

    - Frontend: HTML5, CSS3, JavaScript
    - Backend: PHP 7.4+

Banco de Dados

    - MySQL

Gerenciamento de Dependências

    - Composer

Variáveis de Ambiente

    - VLucas Dotenv

Pré-requisitos

    - Antes de começar, você precisa ter instalado:

        XAMPP 
        Git
        Composer (recomendado)








1 Copiar o projeto

    - git clone https://github.com/ffilipebarroso/acai-santareno.git
    - cd acai-santareno

2. Configurar o ambiente

3. Configurar o banco de dados

4. Instalar dependências (se usar Composer)








Como Usar:

Para o Cliente:

    - Acesse http://localhost/acai_santareno/
    - Preencha as quantidades desejadas
    - Selecione a data de retirada
    - Clique em "Fazer Pedido"

Para o Administrador:
    - Acesse http://localhost/phpmyadmin
    - Veja os pedidos na tabela acai_santareno.pedidos








Solução de Problemas

    - Verifique se MySQL está rodando no XAMPP
    - Confirme as credenciais no arquivo .env
    - pache não está iniciado? Execute: 
        sudo /opt/lampp/lampp start








Segurança

    ✅ Validação de dados de entrada
    ✅ Variáveis de ambiente para dados sensíveis
    ✅ Sanitização de inputs








👨‍💻 Desenvolvedor
    Filipe Barroso
    https://github.com/ffilipebarroso








Gostou do projeto? então deixa uma estrela aí no GitHub hehe!



