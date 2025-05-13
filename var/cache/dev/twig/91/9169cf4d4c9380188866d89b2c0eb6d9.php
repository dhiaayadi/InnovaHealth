<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* offre/commande.html.twig */
class __TwigTemplate_a6aed3e5e5022adc72409aa8a353c51d extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/commande.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/commande.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\">
<head>
  <!-- Basic Page Needs -->
  <meta charset=\"utf-8\">
  <title>Commande - Novena</title>
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/favicon.png"), "html", null, true);
        yield "\" />

  <!-- Essential stylesheets -->
  <link rel=\"stylesheet\" href=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/bootstrap/bootstrap.min.css"), "html", null, true);
        yield "\">
  <link rel=\"stylesheet\" href=\"";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/icofont/icofont.min.css"), "html", null, true);
        yield "\">
  <link rel=\"stylesheet\" href=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/slick-carousel/slick/slick.css"), "html", null, true);
        yield "\">
  <link rel=\"stylesheet\" href=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/slick-carousel/slick/slick-theme.css"), "html", null, true);
        yield "\">

  <!-- Main Stylesheet -->
  <link rel=\"stylesheet\" href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/css/style.css"), "html", null, true);
        yield "\">

  <!-- Leaflet CSS -->
  <link rel=\"stylesheet\" href=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\" />
</head>

<body id=\"top\">
  <header>
    <div class=\"header-top-bar\">
      <div class=\"container\">
        <div class=\"row align-items-center\">
          <div class=\"col-lg-6\">
            <ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
              <li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>support@novena.com</a></li>
              <li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA </li>
            </ul>
          </div>
          <div class=\"col-lg-6\">
            <div class=\"text-lg-right top-right-bar mt-2 mt-lg-0\">
              <a href=\"tel:+23-345-67890\">
                <span>Call Now : </span>
                <span class=\"h4\">823-4565-13456</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
      <div class=\"container\">
        <a class=\"navbar-brand\" href=\"index.html\">
          <img src=\"";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/logo.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
        </a>
        <button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
          aria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
          <span class=\"icofont-navigation-menu\"></span>
        </button>
        <div class=\"collapse navbar-collapse\" id=\"navbarmain\">
          <ul class=\"navbar-nav ml-auto\">
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"";
        // line 62
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_services");
        yield "\">Home</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"about.html\">About</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"";
        // line 64
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offres");
        yield "\">Offres</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"";
        // line 65
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_panier");
        yield "\">Panier</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"contact.html\">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <section class=\"page-title bg-1\">
    <div class=\"overlay\"></div>
    <div class=\"container\">
      <div class=\"row\">
        <div class=\"col-md-12\">
          <div class=\"block text-center\">
            <span class=\"text-white\">Passer une commande</span>
            <h1 class=\"text-capitalize mb-5 text-lg\">Remplissez les détails de votre commande</h1>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class=\"section\">
    <div class=\"container\">
        <div class=\"row justify-content-center\">
            <div class=\"col-lg-8\">
                <div class=\"card p-4 shadow\">
                    <h3 class=\"text-center mb-4\">Formulaire de commande</h3>
                    
                    ";
        // line 94
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 94, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "

                    <div class=\"form-group\">
                        ";
        // line 97
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 97, $this->source); })()), "nom", [], "any", false, false, false, 97), 'label', ["label" => "Nom"]);
        yield "
                        ";
        // line 98
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 98, $this->source); })()), "nom", [], "any", false, false, false, 98), 'widget', ["attr" => ["class" => "form-control", "required" => "required"]]);
        yield "
                        ";
        // line 99
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 99, $this->source); })()), "nom", [], "any", false, false, false, 99), 'errors');
        yield "
                    </div>

                    <div class=\"form-group\">
                        ";
        // line 103
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 103, $this->source); })()), "prenom", [], "any", false, false, false, 103), 'label', ["label" => "Prénom"]);
        yield "
                        ";
        // line 104
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 104, $this->source); })()), "prenom", [], "any", false, false, false, 104), 'widget', ["attr" => ["class" => "form-control", "required" => "required"]]);
        yield "
                        ";
        // line 105
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 105, $this->source); })()), "prenom", [], "any", false, false, false, 105), 'errors');
        yield "
                    </div>

                    <div class=\"form-group\">
                        ";
        // line 109
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 109, $this->source); })()), "montantTotal", [], "any", false, false, false, 109), 'label', ["label" => "Montant Total"]);
        yield "
                        ";
        // line 110
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 110, $this->source); })()), "montantTotal", [], "any", false, false, false, 110), 'widget', ["attr" => ["class" => "form-control", "readonly" => "readonly"]]);
        yield "
                        ";
        // line 111
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 111, $this->source); })()), "montantTotal", [], "any", false, false, false, 111), 'errors');
        yield "
                    </div>

                    <!-- Formulaire de paiement Stripe -->
                    <div class=\"form-group\">
                        <label for=\"card-element\">Informations de carte</label>
                        <div id=\"card-element\" class=\"form-control\"></div>
                        <div id=\"card-errors\" role=\"alert\" class=\"text-danger\"></div>
                    </div>

                    <!-- Champ caché pour le token Stripe -->
                    <input type=\"hidden\" id=\"stripeToken\" name=\"stripeToken\">

                    <div class=\"form-group\">
                        <label for=\"adresseLivraison\">Adresse de Livraison</label>
                        <input type=\"text\" id=\"adresseLivraison\" class=\"form-control\" placeholder=\"Rechercher une adresse...\">
                        <div id=\"map\" style=\"height: 300px; width: 100%; margin-top: 10px;\"></div>

                        <!-- Champs cachés pour latitude, longitude et adresse complète -->
                        ";
        // line 130
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 130, $this->source); })()), "latitude", [], "any", false, false, false, 130), 'widget', ["attr" => ["id" => "commande_latitude"]]);
        yield "
                        ";
        // line 131
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 131, $this->source); })()), "longitude", [], "any", false, false, false, 131), 'widget', ["attr" => ["id" => "commande_longitude"]]);
        yield "
                        ";
        // line 132
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 132, $this->source); })()), "adresseComplete", [], "any", false, false, false, 132), 'widget', ["attr" => ["id" => "commande_adresseComplete"]]);
        yield "
                    </div>

                    <div class=\"form-group\">
                        ";
        // line 136
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 136, $this->source); })()), "adresseMail", [], "any", false, false, false, 136), 'label', ["label" => "Adresse Email"]);
        yield "
                        ";
        // line 137
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 137, $this->source); })()), "adresseMail", [], "any", false, false, false, 137), 'widget', ["attr" => ["class" => "form-control", "required" => "required"]]);
        yield "
                        ";
        // line 138
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 138, $this->source); })()), "adresseMail", [], "any", false, false, false, 138), 'errors');
        yield "
                    </div>

                    <div class=\"form-group\">
                        ";
        // line 142
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 142, $this->source); })()), "remarques", [], "any", false, false, false, 142), 'label', ["label" => "Remarques (Optionnel)"]);
        yield "
                        ";
        // line 143
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 143, $this->source); })()), "remarques", [], "any", false, false, false, 143), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 144
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 144, $this->source); })()), "remarques", [], "any", false, false, false, 144), 'errors');
        yield "
                    </div>

                    <div class=\"text-center\">
                        <button type=\"submit\" class=\"btn btn-primary\">Valider la commande</button>
                    </div>

                    ";
        // line 151
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 151, $this->source); })()), 'form_end');
        yield "
                </div>
            </div>
        </div>
    </div>
  </section>
              
  <!-- Essential Scripts -->
  <script src=\"";
        // line 159
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/jquery/jquery.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 160
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/bootstrap/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 161
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/slick-carousel/slick/slick.min.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 162
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/shuffle/shuffle.min.js"), "html", null, true);
        yield "\"></script>

  <!-- Leaflet JS -->
  <script src=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.js\"></script>

  <!-- Stripe JS -->
  <script src=\"https://js.stripe.com/v3/\"></script>

  <!-- Script pour initialiser la carte avec Leaflet -->
  <script>
    document.addEventListener(\"DOMContentLoaded\", function () {
        // Initialisation de la carte
        const map = L.map('map').setView([48.8566, 2.3522], 12); // Centre sur Paris avec un zoom de 12

        // Ajoutez une couche de tuiles OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href=\"https://www.openstreetmap.org/copyright\">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Écouter les clics sur la carte
        map.on('click', function (e) {
            const { lat, lng } = e.latlng; // Récupérer les coordonnées du clic

            // Mettre à jour les champs cachés pour la latitude et la longitude
            document.getElementById(\"commande_latitude\").value = lat;
            document.getElementById(\"commande_longitude\").value = lng;

            // Géocodage inversé pour récupérer l'adresse complète
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=\${lat}&lon=\${lng}`)
                .then(response => response.json())
                .then(data => {
                    const address = data.display_name; // Adresse complète
                    document.getElementById(\"commande_adresseComplete\").value = address;
                    document.getElementById(\"adresseLivraison\").value = address;
                })
                .catch(error => console.error(\"Erreur de géocodage inversé :\", error));
        });

        // Initialisation de Stripe
        const stripe = Stripe('";
        // line 201
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["stripe_public_key"]) || array_key_exists("stripe_public_key", $context) ? $context["stripe_public_key"] : (function () { throw new RuntimeError('Variable "stripe_public_key" does not exist.', 201, $this->source); })()), "html", null, true);
        yield "');
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        const form = document.querySelector('form');
        const stripeTokenInput = document.getElementById('stripeToken');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const { token, error } = await stripe.createToken(cardElement);

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
            } else {
                stripeTokenInput.value = token.id;
                form.submit();
            }
        });
    });
  </script>
</body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "offre/commande.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  352 => 201,  310 => 162,  306 => 161,  302 => 160,  298 => 159,  287 => 151,  277 => 144,  273 => 143,  269 => 142,  262 => 138,  258 => 137,  254 => 136,  247 => 132,  243 => 131,  239 => 130,  217 => 111,  213 => 110,  209 => 109,  202 => 105,  198 => 104,  194 => 103,  187 => 99,  183 => 98,  179 => 97,  173 => 94,  141 => 65,  137 => 64,  132 => 62,  121 => 54,  87 => 23,  81 => 20,  77 => 19,  73 => 18,  69 => 17,  63 => 14,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\">
<head>
  <!-- Basic Page Needs -->
  <meta charset=\"utf-8\">
  <title>Commande - Novena</title>
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"{{ asset('front-office/images/favicon.png') }}\" />

  <!-- Essential stylesheets -->
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/bootstrap/bootstrap.min.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/icofont/icofont.min.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/slick-carousel/slick/slick.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/slick-carousel/slick/slick-theme.css') }}\">

  <!-- Main Stylesheet -->
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/css/style.css') }}\">

  <!-- Leaflet CSS -->
  <link rel=\"stylesheet\" href=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.css\" />
</head>

<body id=\"top\">
  <header>
    <div class=\"header-top-bar\">
      <div class=\"container\">
        <div class=\"row align-items-center\">
          <div class=\"col-lg-6\">
            <ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
              <li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>support@novena.com</a></li>
              <li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA </li>
            </ul>
          </div>
          <div class=\"col-lg-6\">
            <div class=\"text-lg-right top-right-bar mt-2 mt-lg-0\">
              <a href=\"tel:+23-345-67890\">
                <span>Call Now : </span>
                <span class=\"h4\">823-4565-13456</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
      <div class=\"container\">
        <a class=\"navbar-brand\" href=\"index.html\">
          <img src=\"{{ asset('front-office/images/logo.png') }}\" alt=\"\" class=\"img-fluid\">
        </a>
        <button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
          aria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
          <span class=\"icofont-navigation-menu\"></span>
        </button>
        <div class=\"collapse navbar-collapse\" id=\"navbarmain\">
          <ul class=\"navbar-nav ml-auto\">
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"{{ path('app_services') }}\">Home</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"about.html\">About</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"{{ path('app_offres') }}\">Offres</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"{{ path('app_panier') }}\">Panier</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"contact.html\">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <section class=\"page-title bg-1\">
    <div class=\"overlay\"></div>
    <div class=\"container\">
      <div class=\"row\">
        <div class=\"col-md-12\">
          <div class=\"block text-center\">
            <span class=\"text-white\">Passer une commande</span>
            <h1 class=\"text-capitalize mb-5 text-lg\">Remplissez les détails de votre commande</h1>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class=\"section\">
    <div class=\"container\">
        <div class=\"row justify-content-center\">
            <div class=\"col-lg-8\">
                <div class=\"card p-4 shadow\">
                    <h3 class=\"text-center mb-4\">Formulaire de commande</h3>
                    
                    {{ form_start(form, {'attr': {'novalidate': 'novalidate'}}) }}

                    <div class=\"form-group\">
                        {{ form_label(form.nom, 'Nom') }}
                        {{ form_widget(form.nom, {'attr': {'class': 'form-control', 'required': 'required'}}) }}
                        {{ form_errors(form.nom) }}
                    </div>

                    <div class=\"form-group\">
                        {{ form_label(form.prenom, 'Prénom') }}
                        {{ form_widget(form.prenom, {'attr': {'class': 'form-control', 'required': 'required'}}) }}
                        {{ form_errors(form.prenom) }}
                    </div>

                    <div class=\"form-group\">
                        {{ form_label(form.montantTotal, 'Montant Total') }}
                        {{ form_widget(form.montantTotal, {'attr': {'class': 'form-control', 'readonly': 'readonly'}}) }}
                        {{ form_errors(form.montantTotal) }}
                    </div>

                    <!-- Formulaire de paiement Stripe -->
                    <div class=\"form-group\">
                        <label for=\"card-element\">Informations de carte</label>
                        <div id=\"card-element\" class=\"form-control\"></div>
                        <div id=\"card-errors\" role=\"alert\" class=\"text-danger\"></div>
                    </div>

                    <!-- Champ caché pour le token Stripe -->
                    <input type=\"hidden\" id=\"stripeToken\" name=\"stripeToken\">

                    <div class=\"form-group\">
                        <label for=\"adresseLivraison\">Adresse de Livraison</label>
                        <input type=\"text\" id=\"adresseLivraison\" class=\"form-control\" placeholder=\"Rechercher une adresse...\">
                        <div id=\"map\" style=\"height: 300px; width: 100%; margin-top: 10px;\"></div>

                        <!-- Champs cachés pour latitude, longitude et adresse complète -->
                        {{ form_widget(form.latitude, {'attr': {'id': 'commande_latitude'}}) }}
                        {{ form_widget(form.longitude, {'attr': {'id': 'commande_longitude'}}) }}
                        {{ form_widget(form.adresseComplete, {'attr': {'id': 'commande_adresseComplete'}}) }}
                    </div>

                    <div class=\"form-group\">
                        {{ form_label(form.adresseMail, 'Adresse Email') }}
                        {{ form_widget(form.adresseMail, {'attr': {'class': 'form-control', 'required': 'required'}}) }}
                        {{ form_errors(form.adresseMail) }}
                    </div>

                    <div class=\"form-group\">
                        {{ form_label(form.remarques, 'Remarques (Optionnel)') }}
                        {{ form_widget(form.remarques, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(form.remarques) }}
                    </div>

                    <div class=\"text-center\">
                        <button type=\"submit\" class=\"btn btn-primary\">Valider la commande</button>
                    </div>

                    {{ form_end(form) }}
                </div>
            </div>
        </div>
    </div>
  </section>
              
  <!-- Essential Scripts -->
  <script src=\"{{ asset('front-office/plugins/jquery/jquery.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/bootstrap/bootstrap.min.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/slick-carousel/slick/slick.min.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/shuffle/shuffle.min.js') }}\"></script>

  <!-- Leaflet JS -->
  <script src=\"https://unpkg.com/leaflet@1.9.4/dist/leaflet.js\"></script>

  <!-- Stripe JS -->
  <script src=\"https://js.stripe.com/v3/\"></script>

  <!-- Script pour initialiser la carte avec Leaflet -->
  <script>
    document.addEventListener(\"DOMContentLoaded\", function () {
        // Initialisation de la carte
        const map = L.map('map').setView([48.8566, 2.3522], 12); // Centre sur Paris avec un zoom de 12

        // Ajoutez une couche de tuiles OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href=\"https://www.openstreetmap.org/copyright\">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Écouter les clics sur la carte
        map.on('click', function (e) {
            const { lat, lng } = e.latlng; // Récupérer les coordonnées du clic

            // Mettre à jour les champs cachés pour la latitude et la longitude
            document.getElementById(\"commande_latitude\").value = lat;
            document.getElementById(\"commande_longitude\").value = lng;

            // Géocodage inversé pour récupérer l'adresse complète
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=\${lat}&lon=\${lng}`)
                .then(response => response.json())
                .then(data => {
                    const address = data.display_name; // Adresse complète
                    document.getElementById(\"commande_adresseComplete\").value = address;
                    document.getElementById(\"adresseLivraison\").value = address;
                })
                .catch(error => console.error(\"Erreur de géocodage inversé :\", error));
        });

        // Initialisation de Stripe
        const stripe = Stripe('{{ stripe_public_key }}');
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        const form = document.querySelector('form');
        const stripeTokenInput = document.getElementById('stripeToken');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const { token, error } = await stripe.createToken(cardElement);

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
            } else {
                stripeTokenInput.value = token.id;
                form.submit();
            }
        });
    });
  </script>
</body>
</html>", "offre/commande.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\offre\\commande.html.twig");
    }
}
