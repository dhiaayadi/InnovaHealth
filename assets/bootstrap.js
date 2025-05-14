import { Application } from 'stimulus';
import { definitionsFromContext } from 'stimulus/webpack-helpers';

// Initialise l'application Stimulus
const application = Application.start();

// Charge les contrôleurs Stimulus depuis le dossier 'controllers'
const context = require.context('./controllers', true, /\.js$/);
application.load(definitionsFromContext(context));
