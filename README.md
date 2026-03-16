# empty_project

## Requisições

* PHP 8
* NPM
* GULP
* esbuild
* browserSync

### ambiente
 * Duplique o env.exemple e insira as variáveis de ambiente
 * Edite o nome do projeto, local, e versão em gulpfile.js, composer.json e package.json quando necessário
 * Baixe os ícones SVG em resources/img/icons/
 * Baixe as fontes em resouces/fonts/ 

### composer
  * Baixe o composer

    Antes de instalar, faça as alterações em composer.json. Depois, rode:
    ```
    composer install
    ```
  * Instalações do composer (Inclusos no composer.json)
    - Helpers globais cadud/helpers. (main)
    - Monolog (3.9)
    - php dot env (5.6)
    - phpMailer (6.10)
    - rakit/validation (1.4.0)

## Gulp build
  * Baixar esbuild

    Verifique se já está instalado
    ```
    esbuild --version
    ```
    Se não estiver, instale:
    ```
    npm install --save-exact --save-dev esbuild
    ```
  * browser Sync para ver as alterações em php
    
    Verifique se já está instalado
    ```
    browser-sync --version
    ```
    Se não estiver, instale
    ```
    npm install browser-sync
    ```
  * Compilar o SCSS → CSS
  * Compilar o JS e minifica
  * Copia o JQuery (pode ser adapatado a outras importações de JS)
  * Copia IMG que já são em webp (ou avif) e converte as demais que não estão em webp.
  * Copia as fontes no formato WOFF2
  * Compila os icons SVG em um arquivo único
  * Observa as mudanças em src

## Diretórios

### app
  * Api/
    - Movido para app/Services
  
  * Controllers
    - Pasta para Controllers segundo o padrão MVC
    - Controller.php classe estática base para os demais controllers

  * core/
    - bootstrap.php Deve receber um require em todos os indexes. Seta diretórios, ini, logs e composer.

    * config/
      - config.php Configurações básicas de loggers, mailer e db conn
      - local.php Configurações para o localhost
      - web.php Configurações para o site publicado

    * database/
      - migrations/ 
      - rollbacks/
      - seeds/

    * helpers/
      - Helpers globais

    * routes/
      - Definições de rotas

  * data/
    - Contém arquivos simples de php que retornam arrays de informações para uso nas views

  * Models/
    - Models de entidades conforme o padrão MVC
    - Model.php entidade abstrata, seguindo como base o padrão Laravel

  * Views/
    - Views conforme padrão MVC

    * layouts/
      - Layouts de HTML
    
    * components/
      - Componentes como head, nav, footer
      * ui/ componentes menores

### logs
  * Arquivos .log

### resources
  * Arquivos de entrada de JS, SCSS, IMGs, FONTs e ICONs. É o ponto de edição dos assets do projeto.

### public
  * Nunca editar essa pasta ⚠️
  * É o destino do build, recebe os assets minificados e otimizados para uso no HTML.
