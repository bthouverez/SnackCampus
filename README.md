# SnackCampus

### TODO 
- [ ] Check for JetStream LoginController for login redirections
- [ ] Checkout restauration service structure and data
- [ ] Configure Ldap, write unit tests
- [ ] Update authentication pipeline when Ldap is ok
- [ ] Make mails and contact page work (mail server?)

### TODO internship ?
- [ ] Update or change global CSS template and add in content

## About the project
Website is currently under development and do not have any stable version in production

## Local setup
Open your favorite command-line : 

Clone project:

    git clone https://github.com/bthouverez/SnackCampus

Move into project directory:

    cd SnackCampus

Install all PHP dependencies (creates and fills vendor directory):

    composer install
     
Install all JS dependencies (creates and fills node_modules directory):

    npm install

Copy then edit environment file (setup database informations):
    
    cp .env.example .env
    
Generate project key:

    php artisan key:generate

Migrate and fill up database:

    php artisan migrate:fresh --seed

🟥**Next two commands should be executed in two different terminals as they need to be kept open**🟥

Lauching local webserver:

    php artisan serve
    
Lauching Node.js compiler:

    npm run watch
    

## Developers

2020 - Mallory Cavalheiro & Vincent Roussel - SIO2 Intership

[Documentation](https://markdown-it.github.io/) 

