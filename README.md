# Github setup

---

Using terminal/console, navigate to the folder you want to have Wordpress in and git clone this repository

**SSH** `git clone git@github.com:designbankdb/TheDesignBank.git .`

**HTTPS** `git clone https://github.com/designbankdb/TheDesignBank.git . `

---

# The Challenge

In the project folder there is a Figma file to take styling from, the font is included, but it is your decision how you import this.

All images and fonts can be found in /assets folder

1. Setup a local Wordpress developer enviroment using provided docker compose.yml or any other prefered method.
2. Create a single WordPress homepage for both deskptop and mobile.
3. Use Advanced Custom Field plugin and add two fields to output the "About The Print Bank" heading and text.
4. Try match the Figma design as closely as you can, and make sure the layout is responsive across desktop (1920px) and mobile (402px).

On completion, submit the GitHub or Bitbucket, with code and database, to web@thedesignbank.co.uk.

Use Git as you would normally, committing when you would normally, branching if necessary.

If there are any questions, please reach out to web@thedesignbank.co.uk 


# Wordpress Docker Install

**!! Important make sure that docker deamon is installed and working !!**

Change the 'Volumes' in the 'compose.yml' to link your local folders with those on the docker image.  Run `docker-compose up` this will build the containers, and install WordPress in your local folder. 

Once this has completed you should be able to setup the WordPress site on http://localhost:8080/

---