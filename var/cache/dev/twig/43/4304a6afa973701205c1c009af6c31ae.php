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

/* offre/panier.html.twig */
class __TwigTemplate_b7d88a7b32de7558c0bf60ce84672858 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/panier.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/panier.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\">
<head>
  <!-- Basic Page Needs -->
  <meta charset=\"utf-8\">
  <title>Panier - Novena</title>
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"/front-office/images/favicon.png\" />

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

  <!-- Custom CSS for buttons and compact layout -->
  <style>
    /* Styles pour l'image de l'offre */
    .card-img-top {
      width: 100%; /* Prendre toute la largeur de la colonne */
      height: 150px; /* Définir une hauteur fixe */
      object-fit: cover; /* Couvrir l'espace sans déformation */
      border-top-left-radius: 0.5rem; /* Arrondir les coins supérieurs */
      border-top-right-radius: 0.5rem; /* Arrondir les coins supérieurs */
    }

    /* Styles pour la carte */
    .card {
      margin-bottom: 1rem; /* Réduire l'espace entre les cartes */
      border: 1px solid #e9ecef; /* Ajouter une bordure légère */
      border-radius: 0.5rem; /* Arrondir les coins */
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Ajouter une ombre légère */
    }

    .card-body {
      padding: 0.75rem; /* Réduire l'espace interne */
    }

    .card-title {
      font-size: 1rem; /* Réduire la taille du titre */
      margin-bottom: 0.5rem; /* Réduire l'espace sous le titre */
    }

    .card-text {
      font-size: 0.85rem; /* Réduire la taille du texte */
      margin-bottom: 0.5rem; /* Réduire l'espace sous le texte */
    }

    .card-text small {
      font-size: 0.75rem; /* Réduire la taille du texte secondaire */
    }

    /* Styles pour les boutons \"-\" et \"+\" */
    .btn-quantity {
      padding: 0.2rem 0.4rem; /* Réduire le padding */
      font-size: 0.7rem; /* Réduire la taille de la police */
      line-height: 1.2; /* Ajuster l'espacement */
      border-radius: 0.2rem; /* Arrondir les coins */
      margin: 0 2px; /* Espacement entre les boutons */
    }

    .btn-quantity:hover {
      background-color: #f8f9fa; /* Fond au survol */
      border-color: #bbb; /* Bordure au survol */
    }

    .btn-moins {
      background-color: #dc3545; /* Rouge */
      color: white;
    }

    .btn-plus {
      background-color: #28a745; /* Vert */
      color: white;
    }

    .btn-moins:hover {
      background-color: #c82333; /* Rouge foncé au survol */
    }

    .btn-plus:hover {
      background-color: #218838; /* Vert foncé au survol */
    }

    /* Styles pour le bouton de suppression */
    .btn-supprimer {
      font-size: 0.8rem; /* Réduire la taille de la police */
      padding: 0.25rem 0.5rem; /* Réduire le padding */
    }

    /* Styles pour le total du panier */
    .card.mt-3 {
      margin-top: 1rem !important; /* Réduire l'espace au-dessus du total */
    }

    .card.mt-3 .card-body {
      padding: 0.75rem; /* Réduire l'espace interne */
    }

    .card.mt-3 .card-title {
      font-size: 1.1rem; /* Taille du titre du total */
    }

    .card.mt-3 .card-text {
      font-size: 1.25rem; /* Taille du texte du total */
    }

    /* Styles pour le bouton Commander */
    #btn-commander {
      font-size: 1rem; /* Taille de la police */
      padding: 0.75rem 1.5rem; /* Padding */
      border-radius: 0.5rem; /* Arrondir les coins */
      background-color: #28a745; /* Couleur de fond (vert) */
      border: none; /* Supprimer la bordure */
      transition: background-color 0.3s ease; /* Animation au survol */
    }

    #btn-commander:hover {
      background-color: #218838; /* Couleur de fond au survol */
    }

    #btn-commander i {
      margin-right: 0.5rem; /* Espacement entre l'icône et le texte */
    }
  </style>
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
        // line 162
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
        // line 170
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_services");
        yield "\">Home</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"about.html\">About</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"";
        // line 172
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offres");
        yield "\">Offres</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"";
        // line 173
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
            <span class=\"text-white\">Votre Panier</span>
            <h1 class=\"text-capitalize mb-5 text-lg\">Gérez vos offres</h1>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class=\"section\">
    <div class=\"container\">
      <div class=\"row\">
        <div class=\"col-12\">
          ";
        // line 199
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["panierItems"]) || array_key_exists("panierItems", $context) ? $context["panierItems"] : (function () { throw new RuntimeError('Variable "panierItems" does not exist.', 199, $this->source); })()))) {
            // line 200
            yield "            <div class=\"alert alert-info\" role=\"alert\">
              Votre panier est vide.
            </div>
          ";
        } else {
            // line 204
            yield "            <!-- Initialisation du total -->
            ";
            // line 205
            $context["totalPanier"] = 0;
            // line 206
            yield "
            <!-- Liste des offres dans le panier -->
            ";
            // line 208
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["panierItems"]) || array_key_exists("panierItems", $context) ? $context["panierItems"] : (function () { throw new RuntimeError('Variable "panierItems" does not exist.', 208, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
                // line 209
                yield "              <div class=\"card mb-3\">
                <div class=\"row g-0\">
                  <!-- Image de l'offre -->
                  <div class=\"col-md-3\">
                    ";
                // line 213
                if (CoreExtension::getAttribute($this->env, $this->source, $context["item"], "imageUrl", [], "any", false, false, false, 213)) {
                    // line 214
                    yield "                      <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "imageUrl", [], "any", false, false, false, 214), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "offre", [], "any", false, false, false, 214), "Titre", [], "any", false, false, false, 214), "html", null, true);
                    yield "\" class=\"card-img-top\">
                    ";
                } else {
                    // line 216
                    yield "                      <span class=\"text-muted\">Aucune image</span>
                    ";
                }
                // line 218
                yield "                  </div>
                  <!-- Détails de l'offre -->
                  <div class=\"col-md-9\">
                    <div class=\"card-body\">
                      <h5 class=\"card-title\">";
                // line 222
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "offre", [], "any", false, false, false, 222), "Titre", [], "any", false, false, false, 222), "html", null, true);
                yield "</h5>
                      <p class=\"card-text\">";
                // line 223
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "offre", [], "any", false, false, false, 223), "Description", [], "any", false, false, false, 223), "html", null, true);
                yield "</p>
                      <p class=\"card-text\">
                        <small class=\"text-muted\">Remise : ";
                // line 225
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "offre", [], "any", false, false, false, 225), "remise", [], "any", false, false, false, 225), "html", null, true);
                yield "%</small>
                      </p>
                      <p class=\"card-text\">
                        <small class=\"text-muted\">Quantité : 
                          <button class=\"btn btn-quantity btn-moins\" data-offre-id=\"";
                // line 229
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "offre", [], "any", false, false, false, 229), "id", [], "any", false, false, false, 229), "html", null, true);
                yield "\">-</button>
                          <span class=\"quantite\">";
                // line 230
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantite", [], "any", false, false, false, 230), "html", null, true);
                yield "</span>
                          <button class=\"btn btn-quantity btn-plus\" data-offre-id=\"";
                // line 231
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "offre", [], "any", false, false, false, 231), "id", [], "any", false, false, false, 231), "html", null, true);
                yield "\">+</button>
                        </small>
                      </p>
                      <p class=\"card-text\">
                        <p>Prix avec remise : ";
                // line 235
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "offre", [], "any", false, false, false, 235), "prixAvecRemise", [], "any", false, false, false, 235), "html", null, true);
                yield " €</p>
                      </p>
                      <!-- Bouton pour supprimer l'offre a été supprimé ici -->
                    </div>
                  </div>
                </div>
              </div>

              <!-- Accumulation du total -->
              ";
                // line 244
                $context["totalPanier"] = ((isset($context["totalPanier"]) || array_key_exists("totalPanier", $context) ? $context["totalPanier"] : (function () { throw new RuntimeError('Variable "totalPanier" does not exist.', 244, $this->source); })()) + (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "offre", [], "any", false, false, false, 244), "prixAvecRemise", [], "any", false, false, false, 244) * CoreExtension::getAttribute($this->env, $this->source, $context["item"], "quantite", [], "any", false, false, false, 244)));
                // line 245
                yield "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 246
            yield "
            <!-- Affichage du total du panier -->
            <div class=\"card mt-3\">
              <div class=\"card-body text-right\">
                <div class=\"d-flex justify-content-between align-items-center\">
                  <div>
                    <h4 class=\"card-title\">Total du Panier :</h4>
                    <p class=\"card-text h3\">";
            // line 253
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPanier"]) || array_key_exists("totalPanier", $context) ? $context["totalPanier"] : (function () { throw new RuntimeError('Variable "totalPanier" does not exist.', 253, $this->source); })()), "html", null, true);
            yield " €</p>
                  </div>
                  <!-- Bouton Commander avec redirection vers la page de commande -->
                  <button class=\"btn btn-success btn-lg\" id=\"btn-commander\" onclick=\"window.location.href='";
            // line 256
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_commande_new");
            yield "'\">
                    <i class=\"icofont-cart\"></i> Commander
                  </button>
                </div>
              </div>
            </div>
          ";
        }
        // line 263
        yield "        </div>
      </div>
    </div>
  </section>

  <!-- Floating Cart Button -->
  <div class=\"floating-cart\">
    <a href=\"";
        // line 270
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_panier");
        yield "\" class=\"cart-icon\">
      <i class=\"icofont-cart\"></i>
      <span class=\"cart-count\">";
        // line 272
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 272, $this->source); })()), "session", [], "any", false, false, false, 272), "get", ["panier", []], "method", false, false, false, 272)), "html", null, true);
        yield "</span>
    </a>
  </div>

  <!-- Essential Scripts -->
  <script src=\"";
        // line 277
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/jquery/jquery.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 278
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/bootstrap/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 279
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/slick-carousel/slick/slick.min.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 280
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/shuffle/shuffle.min.js"), "html", null, true);
        yield "\"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const boutonsMoins = document.querySelectorAll('.btn-moins');
      const boutonsPlus = document.querySelectorAll('.btn-plus');

      // Gestion du bouton \"-\"
      boutonsMoins.forEach(bouton => {
        bouton.addEventListener('click', function () {
          const offreId = this.getAttribute('data-offre-id');
          const quantiteElement = this.nextElementSibling; // L'élément qui affiche la quantité

          // Envoyer une requête AJAX pour diminuer la quantité
          fetch(`/panier/diminuer-quantite/\${offreId}`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
          })
            .then(response => response.json())
            .then(data => {
              if (data.message === 'Quantité diminuée') {
                // Mettre à jour l'affichage de la quantité
                const nouvelleQuantite = parseInt(quantiteElement.textContent) - 1;
                quantiteElement.textContent = nouvelleQuantite;

                // Si la quantité atteint 0, supprimer l'élément du DOM
                if (nouvelleQuantite === 0) {
                  const carteOffre = bouton.closest('.card');
                  if (carteOffre) {
                    carteOffre.remove();
                  }
                }
              } else {
                alert('Erreur : ' + data.message);
              }
            })
            .catch(error => {
              console.error('Erreur :', error);
            });
        });
      });

      // Gestion du bouton \"+\"
      boutonsPlus.forEach(bouton => {
        bouton.addEventListener('click', function () {
          const offreId = this.getAttribute('data-offre-id');
          const quantiteElement = this.previousElementSibling; // L'élément qui affiche la quantité

          // Envoyer une requête AJAX pour augmenter la quantité
          fetch(`/panier/augmenter-quantite/\${offreId}`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
          })
            .then(response => response.json())
            .then(data => {
              if (data.message === 'Quantité augmentée') {
                // Mettre à jour l'affichage de la quantité
                const nouvelleQuantite = parseInt(quantiteElement.textContent) + 1;
                quantiteElement.textContent = nouvelleQuantite;
              } else {
                alert('Erreur : ' + data.message);
              }
            })
            .catch(error => {
              console.error('Erreur :', error);
            });
        });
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
        return "offre/panier.html.twig";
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
        return array (  432 => 280,  428 => 279,  424 => 278,  420 => 277,  412 => 272,  407 => 270,  398 => 263,  388 => 256,  382 => 253,  373 => 246,  367 => 245,  365 => 244,  353 => 235,  346 => 231,  342 => 230,  338 => 229,  331 => 225,  326 => 223,  322 => 222,  316 => 218,  312 => 216,  304 => 214,  302 => 213,  296 => 209,  292 => 208,  288 => 206,  286 => 205,  283 => 204,  277 => 200,  275 => 199,  246 => 173,  242 => 172,  237 => 170,  226 => 162,  84 => 23,  78 => 20,  74 => 19,  70 => 18,  66 => 17,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\">
<head>
  <!-- Basic Page Needs -->
  <meta charset=\"utf-8\">
  <title>Panier - Novena</title>
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"/front-office/images/favicon.png\" />

  <!-- Essential stylesheets -->
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/bootstrap/bootstrap.min.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/icofont/icofont.min.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/slick-carousel/slick/slick.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/slick-carousel/slick/slick-theme.css') }}\">

  <!-- Main Stylesheet -->
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/css/style.css') }}\">

  <!-- Custom CSS for buttons and compact layout -->
  <style>
    /* Styles pour l'image de l'offre */
    .card-img-top {
      width: 100%; /* Prendre toute la largeur de la colonne */
      height: 150px; /* Définir une hauteur fixe */
      object-fit: cover; /* Couvrir l'espace sans déformation */
      border-top-left-radius: 0.5rem; /* Arrondir les coins supérieurs */
      border-top-right-radius: 0.5rem; /* Arrondir les coins supérieurs */
    }

    /* Styles pour la carte */
    .card {
      margin-bottom: 1rem; /* Réduire l'espace entre les cartes */
      border: 1px solid #e9ecef; /* Ajouter une bordure légère */
      border-radius: 0.5rem; /* Arrondir les coins */
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Ajouter une ombre légère */
    }

    .card-body {
      padding: 0.75rem; /* Réduire l'espace interne */
    }

    .card-title {
      font-size: 1rem; /* Réduire la taille du titre */
      margin-bottom: 0.5rem; /* Réduire l'espace sous le titre */
    }

    .card-text {
      font-size: 0.85rem; /* Réduire la taille du texte */
      margin-bottom: 0.5rem; /* Réduire l'espace sous le texte */
    }

    .card-text small {
      font-size: 0.75rem; /* Réduire la taille du texte secondaire */
    }

    /* Styles pour les boutons \"-\" et \"+\" */
    .btn-quantity {
      padding: 0.2rem 0.4rem; /* Réduire le padding */
      font-size: 0.7rem; /* Réduire la taille de la police */
      line-height: 1.2; /* Ajuster l'espacement */
      border-radius: 0.2rem; /* Arrondir les coins */
      margin: 0 2px; /* Espacement entre les boutons */
    }

    .btn-quantity:hover {
      background-color: #f8f9fa; /* Fond au survol */
      border-color: #bbb; /* Bordure au survol */
    }

    .btn-moins {
      background-color: #dc3545; /* Rouge */
      color: white;
    }

    .btn-plus {
      background-color: #28a745; /* Vert */
      color: white;
    }

    .btn-moins:hover {
      background-color: #c82333; /* Rouge foncé au survol */
    }

    .btn-plus:hover {
      background-color: #218838; /* Vert foncé au survol */
    }

    /* Styles pour le bouton de suppression */
    .btn-supprimer {
      font-size: 0.8rem; /* Réduire la taille de la police */
      padding: 0.25rem 0.5rem; /* Réduire le padding */
    }

    /* Styles pour le total du panier */
    .card.mt-3 {
      margin-top: 1rem !important; /* Réduire l'espace au-dessus du total */
    }

    .card.mt-3 .card-body {
      padding: 0.75rem; /* Réduire l'espace interne */
    }

    .card.mt-3 .card-title {
      font-size: 1.1rem; /* Taille du titre du total */
    }

    .card.mt-3 .card-text {
      font-size: 1.25rem; /* Taille du texte du total */
    }

    /* Styles pour le bouton Commander */
    #btn-commander {
      font-size: 1rem; /* Taille de la police */
      padding: 0.75rem 1.5rem; /* Padding */
      border-radius: 0.5rem; /* Arrondir les coins */
      background-color: #28a745; /* Couleur de fond (vert) */
      border: none; /* Supprimer la bordure */
      transition: background-color 0.3s ease; /* Animation au survol */
    }

    #btn-commander:hover {
      background-color: #218838; /* Couleur de fond au survol */
    }

    #btn-commander i {
      margin-right: 0.5rem; /* Espacement entre l'icône et le texte */
    }
  </style>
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
            <span class=\"text-white\">Votre Panier</span>
            <h1 class=\"text-capitalize mb-5 text-lg\">Gérez vos offres</h1>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class=\"section\">
    <div class=\"container\">
      <div class=\"row\">
        <div class=\"col-12\">
          {% if panierItems is empty %}
            <div class=\"alert alert-info\" role=\"alert\">
              Votre panier est vide.
            </div>
          {% else %}
            <!-- Initialisation du total -->
            {% set totalPanier = 0 %}

            <!-- Liste des offres dans le panier -->
            {% for item in panierItems %}
              <div class=\"card mb-3\">
                <div class=\"row g-0\">
                  <!-- Image de l'offre -->
                  <div class=\"col-md-3\">
                    {% if item.imageUrl %}
                      <img src=\"{{ item.imageUrl }}\" alt=\"{{ item.offre.Titre }}\" class=\"card-img-top\">
                    {% else %}
                      <span class=\"text-muted\">Aucune image</span>
                    {% endif %}
                  </div>
                  <!-- Détails de l'offre -->
                  <div class=\"col-md-9\">
                    <div class=\"card-body\">
                      <h5 class=\"card-title\">{{ item.offre.Titre }}</h5>
                      <p class=\"card-text\">{{ item.offre.Description }}</p>
                      <p class=\"card-text\">
                        <small class=\"text-muted\">Remise : {{ item.offre.remise }}%</small>
                      </p>
                      <p class=\"card-text\">
                        <small class=\"text-muted\">Quantité : 
                          <button class=\"btn btn-quantity btn-moins\" data-offre-id=\"{{ item.offre.id }}\">-</button>
                          <span class=\"quantite\">{{ item.quantite }}</span>
                          <button class=\"btn btn-quantity btn-plus\" data-offre-id=\"{{ item.offre.id }}\">+</button>
                        </small>
                      </p>
                      <p class=\"card-text\">
                        <p>Prix avec remise : {{ item.offre.prixAvecRemise }} €</p>
                      </p>
                      <!-- Bouton pour supprimer l'offre a été supprimé ici -->
                    </div>
                  </div>
                </div>
              </div>

              <!-- Accumulation du total -->
              {% set totalPanier = totalPanier + (item.offre.prixAvecRemise * item.quantite) %}
            {% endfor %}

            <!-- Affichage du total du panier -->
            <div class=\"card mt-3\">
              <div class=\"card-body text-right\">
                <div class=\"d-flex justify-content-between align-items-center\">
                  <div>
                    <h4 class=\"card-title\">Total du Panier :</h4>
                    <p class=\"card-text h3\">{{ totalPanier }} €</p>
                  </div>
                  <!-- Bouton Commander avec redirection vers la page de commande -->
                  <button class=\"btn btn-success btn-lg\" id=\"btn-commander\" onclick=\"window.location.href='{{ path('app_commande_new') }}'\">
                    <i class=\"icofont-cart\"></i> Commander
                  </button>
                </div>
              </div>
            </div>
          {% endif %}
        </div>
      </div>
    </div>
  </section>

  <!-- Floating Cart Button -->
  <div class=\"floating-cart\">
    <a href=\"{{ path('app_panier') }}\" class=\"cart-icon\">
      <i class=\"icofont-cart\"></i>
      <span class=\"cart-count\">{{ app.session.get('panier', [])|length }}</span>
    </a>
  </div>

  <!-- Essential Scripts -->
  <script src=\"{{ asset('front-office/plugins/jquery/jquery.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/bootstrap/bootstrap.min.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/slick-carousel/slick/slick.min.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/shuffle/shuffle.min.js') }}\"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const boutonsMoins = document.querySelectorAll('.btn-moins');
      const boutonsPlus = document.querySelectorAll('.btn-plus');

      // Gestion du bouton \"-\"
      boutonsMoins.forEach(bouton => {
        bouton.addEventListener('click', function () {
          const offreId = this.getAttribute('data-offre-id');
          const quantiteElement = this.nextElementSibling; // L'élément qui affiche la quantité

          // Envoyer une requête AJAX pour diminuer la quantité
          fetch(`/panier/diminuer-quantite/\${offreId}`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
          })
            .then(response => response.json())
            .then(data => {
              if (data.message === 'Quantité diminuée') {
                // Mettre à jour l'affichage de la quantité
                const nouvelleQuantite = parseInt(quantiteElement.textContent) - 1;
                quantiteElement.textContent = nouvelleQuantite;

                // Si la quantité atteint 0, supprimer l'élément du DOM
                if (nouvelleQuantite === 0) {
                  const carteOffre = bouton.closest('.card');
                  if (carteOffre) {
                    carteOffre.remove();
                  }
                }
              } else {
                alert('Erreur : ' + data.message);
              }
            })
            .catch(error => {
              console.error('Erreur :', error);
            });
        });
      });

      // Gestion du bouton \"+\"
      boutonsPlus.forEach(bouton => {
        bouton.addEventListener('click', function () {
          const offreId = this.getAttribute('data-offre-id');
          const quantiteElement = this.previousElementSibling; // L'élément qui affiche la quantité

          // Envoyer une requête AJAX pour augmenter la quantité
          fetch(`/panier/augmenter-quantite/\${offreId}`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
          })
            .then(response => response.json())
            .then(data => {
              if (data.message === 'Quantité augmentée') {
                // Mettre à jour l'affichage de la quantité
                const nouvelleQuantite = parseInt(quantiteElement.textContent) + 1;
                quantiteElement.textContent = nouvelleQuantite;
              } else {
                alert('Erreur : ' + data.message);
              }
            })
            .catch(error => {
              console.error('Erreur :', error);
            });
        });
      });
    });
  </script>
</body>
</html>", "offre/panier.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\offre\\panier.html.twig");
    }
}
