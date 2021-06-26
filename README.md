# SnackCampus

### TODO 
- [ ] Translate
- [ ] Migrate to PHP 8
- [ ] Write feature tests
- [ ] Generate more test data
- [ ] Setup in Laravel Sail (Docker)
- [ ] Automatic pull on prod when commit
- [ ] Communicate about project (when close to prod)
- [ ] Make mails and contact page work (mail server?)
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

Copy then edit environment file (config database and AD access):
    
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

### Main developers

Bastien Thouverez - development

Yann Damian - administration, hosting

### Contributors
2021 - Mallory Cavalheiro & Vincent Roussel (initiators) - SIO2 internship

[Documentation](https://markdown-it.github.io/) 

