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

/* offre/offres.html.twig */
class __TwigTemplate_0ab78e9ef360666ad891bf89e030d6b6 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/offres.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/offres.html.twig"));

        // line 1
        yield "<!DOCTYPE html>

<!--
 // WEBSITE: https://themefisher.com
 // TWITTER: https://twitter.com/themefisher
 // FACEBOOK: https://www.facebook.com/themefisher
 // GITHUB: https://github.com/themefisher/
-->

<html lang=\"en\">
<head>
  <!-- Basic Page Needs -->
  <meta charset=\"utf-8\">
  <title>Novena - Health Care &amp; Medical Template</title>

  <!-- Mobile Specific Metas -->
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"front-office/images/favicon.png\" />

  <!-- Essential Stylesheets -->
  <link rel=\"stylesheet\" href=\"front-office/plugins/bootstrap/bootstrap.min.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/icofont/icofont.min.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/slick-carousel/slick/slick.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/slick-carousel/slick/slick-theme.css\">

  <!-- Main Stylesheet -->
  <link rel=\"stylesheet\" href=\"front-office/css/style.css\">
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
        <img src=\"front-office/images/logo.png\" alt=\"\" class=\"img-fluid\">
      </a>

      <button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
        aria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
        <span class=\"icofont-navigation-menu\"></span>
      </button>

      <div class=\"collapse navbar-collapse\" id=\"navbarmain\">
        <ul class=\"navbar-nav ml-auto\">
          <a class=\"nav-link\" href=\"";
        // line 72
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_services");
        yield "\">Home</a>
          <li class=\"nav-item\"><a class=\"nav-link\" href=\"about.html\">About</a></li>
          <a class=\"nav-link\" href=\"";
        // line 74
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offres");
        yield "\">Offres</a>

          <li class=\"nav-item dropdown\">
            <a class=\"nav-link dropdown-toggle\" href=\"department.html\" id=\"dropdown02\" data-toggle=\"dropdown\"
              aria-haspopup=\"true\" aria-expanded=\"false\">Department <i class=\"icofont-thin-down\"></i></a>
            <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
              <li><a class=\"dropdown-item\" href=\"department.html\">Departments</a></li>
              <li><a class=\"dropdown-item\" href=\"department-single.html\">Department Single</a></li>
              <li class=\"dropdown dropdown-submenu dropright\">
                <a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0301\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
                <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0301\">
                  <li><a class=\"dropdown-item\" href=\"index.html\">Submenu 01</a></li>
                  <li><a class=\"dropdown-item\" href=\"index.html\">Submenu 02</a></li>
                </ul>
              </li>
            </ul>
          </li>

          <li class=\"nav-item dropdown\">
            <a class=\"nav-link dropdown-toggle\" href=\"doctor.html\" id=\"dropdown03\" data-toggle=\"dropdown\"
              aria-haspopup=\"true\" aria-expanded=\"false\">Doctors <i class=\"icofont-thin-down\"></i></a>
            <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown03\">
              <li><a class=\"dropdown-item\" href=\"doctor.html\">Doctors</a></li>
              <li><a class=\"dropdown-item\" href=\"doctor-single.html\">Doctor Single</a></li>
              <li><a class=\"dropdown-item\" href=\"appoinment.html\">Appoinment</a></li>
              <li class=\"dropdown dropdown-submenu dropleft\">
                <a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0501\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
                <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0501\">
                  <li><a class=\"dropdown-item\" href=\"index.html\">Submenu 01</a></li>
                  <li><a class=\"dropdown-item\" href=\"index.html\">Submenu 02</a></li>
                </ul>
              </li>
            </ul>
          </li>

          <li class=\"nav-item dropdown\">
            <a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
              aria-haspopup=\"true\" aria-expanded=\"false\">Blog <i class=\"icofont-thin-down\"></i></a>
            <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
              <li><a class=\"dropdown-item\" href=\"blog-sidebar.html\">Blog with Sidebar</a></li>
              <li><a class=\"dropdown-item\" href=\"blog-single.html\">Blog Single</a></li>
            </ul>
          </li>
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
          <span class=\"text-white\">Our Offres</span>
          <h1 class=\"text-capitalize mb-5 text-lg\">What We Do</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section Offres-2\">
  <div class=\"container\">
    <div class=\"row\">
      ";
        // line 141
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["offres"]) || array_key_exists("offres", $context) ? $context["offres"] : (function () { throw new RuntimeError('Variable "offres" does not exist.', 141, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["offre"]) {
            // line 142
            yield "        <div class=\"col-lg-4 col-md-6 mb-4\">
          <div class=\"card\">
            ";
            // line 144
            if (CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "image", [], "any", false, false, false, 144)) {
                // line 145
                yield "              <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/offres/" . CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "image", [], "any", false, false, false, 145))), "html", null, true);
                yield "\" class=\"card-img-top\" alt=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "Titre", [], "any", false, false, false, 145), "html", null, true);
                yield "\">
            ";
            }
            // line 147
            yield "            <div class=\"card-body\">
              <h5 class=\"card-title\">";
            // line 148
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "Titre", [], "any", false, false, false, 148), "html", null, true);
            yield "</h5>
              <p class=\"card-text\">";
            // line 149
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "Description", [], "any", false, false, false, 149), "html", null, true);
            yield "</p>
              <ul class=\"list-unstyled\">
                <li><strong>Date de début :</strong> ";
            // line 151
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "dateDebut", [], "any", false, false, false, 151), "d/m/Y"), "html", null, true);
            yield "</li>
                <li><strong>Date de fin :</strong> ";
            // line 152
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "dateFin", [], "any", false, false, false, 152), "d/m/Y"), "html", null, true);
            yield "</li>
                <li><strong>Remise :</strong> ";
            // line 153
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "remise", [], "any", false, false, false, 153), "html", null, true);
            yield "%</li>
                <li><strong>Prix :</strong> ";
            // line 154
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "prix", [], "any", false, false, false, 154), "html", null, true);
            yield " TND</li>
                <p>Prix avec remise : ";
            // line 155
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "prixAvecRemise", [], "any", false, false, false, 155), "html", null, true);
            yield " €</p>

                <li><strong>Sponsor :</strong> ";
            // line 157
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "Sponsor", [], "any", false, false, false, 157)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "Sponsor", [], "any", false, false, false, 157), "nom", [], "any", false, false, false, 157), "html", null, true)) : ("Aucun sponsor"));
            yield "</li>
              </ul>
              <button class=\"btn btn-primary btn-add-to-cart\" data-offre-id=\"";
            // line 159
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "id", [], "any", false, false, false, 159), "html", null, true);
            yield "\">
                <i class=\"icofont-plus\"></i>
              </button>
            </div>
          </div>
        </div>
      ";
            $context['_iterated'] = true;
        }
        // line 165
        if (!$context['_iterated']) {
            // line 166
            yield "        <div class=\"col-12\">
          <p class=\"text-center\">Aucune offre disponible pour le moment.</p>
        </div>
      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['offre'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 170
        yield "    </div>
  </div>
</section>


<section class=\"section cta-page\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-lg-7\">
        <div class=\"cta-content\">
          <div class=\"divider mb-4\"></div>
          <h2 class=\"mb-5 text-lg\">We are pleased to offer you the <span class=\"title-color\">chance to have the healthy</span></h2>
          <a href=\"appoinment.html\" class=\"btn btn-main-2 btn-round-full\">Get appoinment<i class=\"icofont-simple-right ml-2\"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer Start -->
<footer class=\"footer section gray-bg\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-lg-4 mr-auto col-sm-6\">
        <div class=\"widget mb-5 mb-lg-0\">
          <div class=\"logo mb-4\">
            <img src=\"front-office/images/logo.png\" alt=\"\" class=\"img-fluid\">
          </div>
          <p>Tempora dolorem voluptatum nam vero assumenda voluptate, facilis ad eos obcaecati tenetur veritatis eveniet distinctio possimus.</p>
          <ul class=\"list-inline footer-socials mt-4\">
            <li class=\"list-inline-item\">
              <a href=\"https://www.facebook.com/themefisher\"><i class=\"icofont-facebook\"></i></a>
            </li>
            <li class=\"list-inline-item\">
              <a href=\"https://twitter.com/themefisher\"><i class=\"icofont-twitter\"></i></a>
            </li>
            <li class=\"list-inline-item\">
              <a href=\"https://www.pinterest.com/themefisher/\"><i class=\"icofont-linkedin\"></i></a>
            </li>
          </ul>
        </div>
      </div>

      <div class=\"col-lg-2 col-md-6 col-sm-6\">
        <div class=\"widget mb-5 mb-lg-0\">
          <h4 class=\"text-capitalize mb-3\">Department</h4>
          <div class=\"divider mb-4\"></div>
          <ul class=\"list-unstyled footer-menu lh-35\">
            <li><a href=\"#!\">Surgery</a></li>
            <li><a href=\"#!\">Wome's Health</a></li>
            <li><a href=\"#!\">Radiology</a></li>
            <li><a href=\"#!\">Cardioc</a></li>
            <li><a href=\"#!\">Medicine</a></li>
          </ul>
        </div>
      </div>

      <div class=\"col-lg-2 col-md-6 col-sm-6\">
        <div class=\"widget mb-5 mb-lg-0\">
          <h4 class=\"text-capitalize mb-3\">Support</h4>
          <div class=\"divider mb-4\"></div>
          <ul class=\"list-unstyled footer-menu lh-35\">
            <li><a href=\"#!\">Terms & Conditions</a></li>
            <li><a href=\"#!\">Privacy Policy</a></li>
            <li><a href=\"#!\">Company Support</a></li>
            <li><a href=\"#!\">FAQuestions</a></li>
            <li><a href=\"#!\">Company Licence</a></li>
          </ul>
        </div>
      </div>

      <div class=\"col-lg-3 col-md-6 col-sm-6\">
        <div class=\"widget widget-contact mb-5 mb-lg-0\">
          <h4 class=\"text-capitalize mb-3\">Get in Touch</h4>
          <div class=\"divider mb-4\"></div>
          <div class=\"footer-contact-block mb-4\">
            <div class=\"icon d-flex align-items-center\">
              <i class=\"icofont-email mr-3\"></i>
              <span class=\"h6 mb-0\">Support Available for 24/7</span>
            </div>
            <h4 class=\"mt-2\"><a href=\"mailto:support@email.com\">Support@email.com</a></h4>
          </div>
          <div class=\"footer-contact-block\">
            <div class=\"icon d-flex align-items-center\">
              <i class=\"icofont-support mr-3\"></i>
              <span class=\"h6 mb-0\">Mon to Fri : 08:30 - 18:00</span>
            </div>
            <h4 class=\"mt-2\"><a href=\"tel:+23-345-67890\">+23-456-6588</a></h4>
          </div>
        </div>
      </div>
    </div>

    <div class=\"footer-btm py-4 mt-5\">
      <div class=\"row align-items-center justify-content-between\">
        <div class=\"col-lg-6\">
          <div class=\"copyright\">
            Copyright &copy; 2021, Designed &amp; Developed by <a href=\"https://themefisher.com/\">Themefisher</a>
          </div>
        </div>
        <div class=\"col-lg-6\">
          <div class=\"subscribe-form text-lg-right mt-5 mt-lg-0\">
            <form action=\"#\" class=\"subscribe\">
              <input type=\"text\" class=\"form-control\" placeholder=\"Your Email address\" required>
              <button type=\"submit\" class=\"btn btn-main-2 btn-round-full\">Subscribe</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Floating Cart Button -->
<div class=\"floating-cart\">
  <a href=\"";
        // line 285
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_panier");
        yield "\" class=\"cart-icon\">
    <i class=\"icofont-cart\"></i>
    <span class=\"cart-count\">";
        // line 287
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 287, $this->source); })()), "session", [], "any", false, false, false, 287), "get", ["panier"], "method", false, false, false, 287)), "html", null, true);
        yield "</span>
  </a>
</div>

<!-- Essential Scripts -->
<script src=\"front-office/plugins/jquery/jquery.js\"></script>
<script src=\"front-office/plugins/bootstrap/bootstrap.min.js\"></script>
<script src=\"front-office/plugins/slick-carousel/slick/slick.min.js\"></script>
<script src=\"front-office/plugins/shuffle/shuffle.min.js\"></script>

<!-- Google Map -->
<script src=\"https://maps.googleapis.com/maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA\"></script>
<script src=\"front-office/plugins/google-map/gmap.js\"></script>

<script src=\"js/script.js\"></script>

<!-- Styles for the Add to Cart Button -->
<style>
  .btn-add-to-cart {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #007bff;
    color: white;
    border: none;
    transition: background-color 0.3s ease;
  }

  .btn-add-to-cart:hover {
    background-color: #0056b3;
    text-decoration: none;
  }

  .btn-add-to-cart i {
    font-size: 20px;
  }

  /* Floating Cart Button Styles */
  .floating-cart {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
  }

  .cart-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    background-color: #007bff;
    border-radius: 50%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    color: white;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }

  .cart-icon:hover {
    background-color: #0056b3;
  }

  .cart-icon i {
    font-size: 24px;
  }

  .cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background-color: red;
    color: white;
    border-radius: 50%;
    padding: 5px 8px;
    font-size: 12px;
  }
</style>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const addToCartButtons = document.querySelectorAll('.btn-add-to-cart');

    addToCartButtons.forEach(button => {
      button.addEventListener('click', function () {
        const offreId = this.getAttribute('data-offre-id');

        fetch(`/offre/ajouter-au-panier/\${offreId}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
        })
          .then(response => response.json())
          .then(data => {
            if (data.message === 'Offre ajoutée au panier') {
              const cartCount = document.querySelector('.cart-count');
              if (cartCount) {
                cartCount.textContent = data.panier_count;
              }
              alert('Offre ajoutée au panier !');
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
        return "offre/offres.html.twig";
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
        return array (  397 => 287,  392 => 285,  275 => 170,  266 => 166,  264 => 165,  253 => 159,  248 => 157,  243 => 155,  239 => 154,  235 => 153,  231 => 152,  227 => 151,  222 => 149,  218 => 148,  215 => 147,  207 => 145,  205 => 144,  201 => 142,  196 => 141,  126 => 74,  121 => 72,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>

<!--
 // WEBSITE: https://themefisher.com
 // TWITTER: https://twitter.com/themefisher
 // FACEBOOK: https://www.facebook.com/themefisher
 // GITHUB: https://github.com/themefisher/
-->

<html lang=\"en\">
<head>
  <!-- Basic Page Needs -->
  <meta charset=\"utf-8\">
  <title>Novena - Health Care &amp; Medical Template</title>

  <!-- Mobile Specific Metas -->
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"front-office/images/favicon.png\" />

  <!-- Essential Stylesheets -->
  <link rel=\"stylesheet\" href=\"front-office/plugins/bootstrap/bootstrap.min.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/icofont/icofont.min.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/slick-carousel/slick/slick.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/slick-carousel/slick/slick-theme.css\">

  <!-- Main Stylesheet -->
  <link rel=\"stylesheet\" href=\"front-office/css/style.css\">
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
        <img src=\"front-office/images/logo.png\" alt=\"\" class=\"img-fluid\">
      </a>

      <button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
        aria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
        <span class=\"icofont-navigation-menu\"></span>
      </button>

      <div class=\"collapse navbar-collapse\" id=\"navbarmain\">
        <ul class=\"navbar-nav ml-auto\">
          <a class=\"nav-link\" href=\"{{ path('app_services') }}\">Home</a>
          <li class=\"nav-item\"><a class=\"nav-link\" href=\"about.html\">About</a></li>
          <a class=\"nav-link\" href=\"{{ path('app_offres') }}\">Offres</a>

          <li class=\"nav-item dropdown\">
            <a class=\"nav-link dropdown-toggle\" href=\"department.html\" id=\"dropdown02\" data-toggle=\"dropdown\"
              aria-haspopup=\"true\" aria-expanded=\"false\">Department <i class=\"icofont-thin-down\"></i></a>
            <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
              <li><a class=\"dropdown-item\" href=\"department.html\">Departments</a></li>
              <li><a class=\"dropdown-item\" href=\"department-single.html\">Department Single</a></li>
              <li class=\"dropdown dropdown-submenu dropright\">
                <a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0301\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
                <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0301\">
                  <li><a class=\"dropdown-item\" href=\"index.html\">Submenu 01</a></li>
                  <li><a class=\"dropdown-item\" href=\"index.html\">Submenu 02</a></li>
                </ul>
              </li>
            </ul>
          </li>

          <li class=\"nav-item dropdown\">
            <a class=\"nav-link dropdown-toggle\" href=\"doctor.html\" id=\"dropdown03\" data-toggle=\"dropdown\"
              aria-haspopup=\"true\" aria-expanded=\"false\">Doctors <i class=\"icofont-thin-down\"></i></a>
            <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown03\">
              <li><a class=\"dropdown-item\" href=\"doctor.html\">Doctors</a></li>
              <li><a class=\"dropdown-item\" href=\"doctor-single.html\">Doctor Single</a></li>
              <li><a class=\"dropdown-item\" href=\"appoinment.html\">Appoinment</a></li>
              <li class=\"dropdown dropdown-submenu dropleft\">
                <a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0501\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
                <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0501\">
                  <li><a class=\"dropdown-item\" href=\"index.html\">Submenu 01</a></li>
                  <li><a class=\"dropdown-item\" href=\"index.html\">Submenu 02</a></li>
                </ul>
              </li>
            </ul>
          </li>

          <li class=\"nav-item dropdown\">
            <a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
              aria-haspopup=\"true\" aria-expanded=\"false\">Blog <i class=\"icofont-thin-down\"></i></a>
            <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
              <li><a class=\"dropdown-item\" href=\"blog-sidebar.html\">Blog with Sidebar</a></li>
              <li><a class=\"dropdown-item\" href=\"blog-single.html\">Blog Single</a></li>
            </ul>
          </li>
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
          <span class=\"text-white\">Our Offres</span>
          <h1 class=\"text-capitalize mb-5 text-lg\">What We Do</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section Offres-2\">
  <div class=\"container\">
    <div class=\"row\">
      {% for offre in offres %}
        <div class=\"col-lg-4 col-md-6 mb-4\">
          <div class=\"card\">
            {% if offre.image %}
              <img src=\"{{ asset('uploads/offres/' ~ offre.image) }}\" class=\"card-img-top\" alt=\"{{ offre.Titre }}\">
            {% endif %}
            <div class=\"card-body\">
              <h5 class=\"card-title\">{{ offre.Titre }}</h5>
              <p class=\"card-text\">{{ offre.Description }}</p>
              <ul class=\"list-unstyled\">
                <li><strong>Date de début :</strong> {{ offre.dateDebut|date('d/m/Y') }}</li>
                <li><strong>Date de fin :</strong> {{ offre.dateFin|date('d/m/Y') }}</li>
                <li><strong>Remise :</strong> {{ offre.remise }}%</li>
                <li><strong>Prix :</strong> {{ offre.prix }} TND</li>
                <p>Prix avec remise : {{ offre.prixAvecRemise }} €</p>

                <li><strong>Sponsor :</strong> {{ offre.Sponsor ? offre.Sponsor.nom : 'Aucun sponsor' }}</li>
              </ul>
              <button class=\"btn btn-primary btn-add-to-cart\" data-offre-id=\"{{ offre.id }}\">
                <i class=\"icofont-plus\"></i>
              </button>
            </div>
          </div>
        </div>
      {% else %}
        <div class=\"col-12\">
          <p class=\"text-center\">Aucune offre disponible pour le moment.</p>
        </div>
      {% endfor %}
    </div>
  </div>
</section>


<section class=\"section cta-page\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-lg-7\">
        <div class=\"cta-content\">
          <div class=\"divider mb-4\"></div>
          <h2 class=\"mb-5 text-lg\">We are pleased to offer you the <span class=\"title-color\">chance to have the healthy</span></h2>
          <a href=\"appoinment.html\" class=\"btn btn-main-2 btn-round-full\">Get appoinment<i class=\"icofont-simple-right ml-2\"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer Start -->
<footer class=\"footer section gray-bg\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-lg-4 mr-auto col-sm-6\">
        <div class=\"widget mb-5 mb-lg-0\">
          <div class=\"logo mb-4\">
            <img src=\"front-office/images/logo.png\" alt=\"\" class=\"img-fluid\">
          </div>
          <p>Tempora dolorem voluptatum nam vero assumenda voluptate, facilis ad eos obcaecati tenetur veritatis eveniet distinctio possimus.</p>
          <ul class=\"list-inline footer-socials mt-4\">
            <li class=\"list-inline-item\">
              <a href=\"https://www.facebook.com/themefisher\"><i class=\"icofont-facebook\"></i></a>
            </li>
            <li class=\"list-inline-item\">
              <a href=\"https://twitter.com/themefisher\"><i class=\"icofont-twitter\"></i></a>
            </li>
            <li class=\"list-inline-item\">
              <a href=\"https://www.pinterest.com/themefisher/\"><i class=\"icofont-linkedin\"></i></a>
            </li>
          </ul>
        </div>
      </div>

      <div class=\"col-lg-2 col-md-6 col-sm-6\">
        <div class=\"widget mb-5 mb-lg-0\">
          <h4 class=\"text-capitalize mb-3\">Department</h4>
          <div class=\"divider mb-4\"></div>
          <ul class=\"list-unstyled footer-menu lh-35\">
            <li><a href=\"#!\">Surgery</a></li>
            <li><a href=\"#!\">Wome's Health</a></li>
            <li><a href=\"#!\">Radiology</a></li>
            <li><a href=\"#!\">Cardioc</a></li>
            <li><a href=\"#!\">Medicine</a></li>
          </ul>
        </div>
      </div>

      <div class=\"col-lg-2 col-md-6 col-sm-6\">
        <div class=\"widget mb-5 mb-lg-0\">
          <h4 class=\"text-capitalize mb-3\">Support</h4>
          <div class=\"divider mb-4\"></div>
          <ul class=\"list-unstyled footer-menu lh-35\">
            <li><a href=\"#!\">Terms & Conditions</a></li>
            <li><a href=\"#!\">Privacy Policy</a></li>
            <li><a href=\"#!\">Company Support</a></li>
            <li><a href=\"#!\">FAQuestions</a></li>
            <li><a href=\"#!\">Company Licence</a></li>
          </ul>
        </div>
      </div>

      <div class=\"col-lg-3 col-md-6 col-sm-6\">
        <div class=\"widget widget-contact mb-5 mb-lg-0\">
          <h4 class=\"text-capitalize mb-3\">Get in Touch</h4>
          <div class=\"divider mb-4\"></div>
          <div class=\"footer-contact-block mb-4\">
            <div class=\"icon d-flex align-items-center\">
              <i class=\"icofont-email mr-3\"></i>
              <span class=\"h6 mb-0\">Support Available for 24/7</span>
            </div>
            <h4 class=\"mt-2\"><a href=\"mailto:support@email.com\">Support@email.com</a></h4>
          </div>
          <div class=\"footer-contact-block\">
            <div class=\"icon d-flex align-items-center\">
              <i class=\"icofont-support mr-3\"></i>
              <span class=\"h6 mb-0\">Mon to Fri : 08:30 - 18:00</span>
            </div>
            <h4 class=\"mt-2\"><a href=\"tel:+23-345-67890\">+23-456-6588</a></h4>
          </div>
        </div>
      </div>
    </div>

    <div class=\"footer-btm py-4 mt-5\">
      <div class=\"row align-items-center justify-content-between\">
        <div class=\"col-lg-6\">
          <div class=\"copyright\">
            Copyright &copy; 2021, Designed &amp; Developed by <a href=\"https://themefisher.com/\">Themefisher</a>
          </div>
        </div>
        <div class=\"col-lg-6\">
          <div class=\"subscribe-form text-lg-right mt-5 mt-lg-0\">
            <form action=\"#\" class=\"subscribe\">
              <input type=\"text\" class=\"form-control\" placeholder=\"Your Email address\" required>
              <button type=\"submit\" class=\"btn btn-main-2 btn-round-full\">Subscribe</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Floating Cart Button -->
<div class=\"floating-cart\">
  <a href=\"{{ path('app_panier') }}\" class=\"cart-icon\">
    <i class=\"icofont-cart\"></i>
    <span class=\"cart-count\">{{ app.session.get('panier')|length }}</span>
  </a>
</div>

<!-- Essential Scripts -->
<script src=\"front-office/plugins/jquery/jquery.js\"></script>
<script src=\"front-office/plugins/bootstrap/bootstrap.min.js\"></script>
<script src=\"front-office/plugins/slick-carousel/slick/slick.min.js\"></script>
<script src=\"front-office/plugins/shuffle/shuffle.min.js\"></script>

<!-- Google Map -->
<script src=\"https://maps.googleapis.com/maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA\"></script>
<script src=\"front-office/plugins/google-map/gmap.js\"></script>

<script src=\"js/script.js\"></script>

<!-- Styles for the Add to Cart Button -->
<style>
  .btn-add-to-cart {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #007bff;
    color: white;
    border: none;
    transition: background-color 0.3s ease;
  }

  .btn-add-to-cart:hover {
    background-color: #0056b3;
    text-decoration: none;
  }

  .btn-add-to-cart i {
    font-size: 20px;
  }

  /* Floating Cart Button Styles */
  .floating-cart {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
  }

  .cart-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    background-color: #007bff;
    border-radius: 50%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    color: white;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }

  .cart-icon:hover {
    background-color: #0056b3;
  }

  .cart-icon i {
    font-size: 24px;
  }

  .cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background-color: red;
    color: white;
    border-radius: 50%;
    padding: 5px 8px;
    font-size: 12px;
  }
</style>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const addToCartButtons = document.querySelectorAll('.btn-add-to-cart');

    addToCartButtons.forEach(button => {
      button.addEventListener('click', function () {
        const offreId = this.getAttribute('data-offre-id');

        fetch(`/offre/ajouter-au-panier/\${offreId}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
        })
          .then(response => response.json())
          .then(data => {
            if (data.message === 'Offre ajoutée au panier') {
              const cartCount = document.querySelector('.cart-count');
              if (cartCount) {
                cartCount.textContent = data.panier_count;
              }
              alert('Offre ajoutée au panier !');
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
</html>", "offre/offres.html.twig", "C:\\Users\\bilel\\Downloads\\InnovaHealth-newbranch\\InnovaHealth-newbranch\\templates\\offre\\offres.html.twig");
    }
}
