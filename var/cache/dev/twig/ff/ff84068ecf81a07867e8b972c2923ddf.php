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

/* inscription_formation/InscritFormationFronte.html.twig */
class __TwigTemplate_339b4b15c924f6c60bd3537a7d8663f7 extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "inscription_formation/InscritFormationFronte.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "inscription_formation/InscritFormationFronte.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\">
<head>
  <!-- Basic Page Needs -->
  <meta charset=\"utf-8\">
  <title>Novena - Health Care &amp; Medical Template</title>
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/favicon.png"), "html", null, true);
        yield "\">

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
</head>

<body id=\"top\">
  <header>
    <div class=\"header-top-bar\">
      <div class=\"container\">
        <div class=\"row align-items-center\">
          <div class=\"col-lg-6\">
            <ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
              <li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>support@novena.com</a></li>
              <li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA</li>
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
        <a class=\"navbar-brand\" href=\"";
        // line 50
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_front");
        yield "\">
          <img src=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/logo.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
        </a>
        <button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\" aria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
          <span class=\"icofont-navigation-menu\"></span>
        </button>
        <div class=\"collapse navbar-collapse\" id=\"navbarmain\">
          <ul class=\"navbar-nav ml-auto\">
            <li class=\"nav-item active\"><a class=\"nav-link\" href=\"";
        // line 58
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_front");
        yield "\">Home</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">About</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"";
        // line 60
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste_front");
        yield "\">Formations</a></li>
            <li class=\"nav-item dropdown\">
              <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown02\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Department <i class=\"icofont-thin-down\"></i></a>
              <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
                <li><a class=\"dropdown-item\" href=\"#\">Departments</a></li>
                <li><a class=\"dropdown-item\" href=\"#\">Department Single</a></li>
              </ul>
            </li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  ";
        // line 75
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 139
        yield "
  <!-- Footer -->
  <footer class=\"footer section gray-bg\">
    <div class=\"container\">
      <div class=\"row\">
        <div class=\"col-lg-4 mr-auto col-sm-6\">
          <div class=\"widget mb-5 mb-lg-0\">
            <div class=\"logo mb-4\">
              <img src=\"";
        // line 147
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/logo.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
            </div>
            <p>Tempora dolorem voluptatum nam vero assumenda voluptate, facilis ad eos obcaecati tenetur veritatis eveniet distinctio possimus.</p>
            <ul class=\"list-inline footer-socials mt-4\">
              <li class=\"list-inline-item\"><a href=\"https://www.facebook.com/themefisher\"><i class=\"icofont-facebook\"></i></a></li>
              <li class=\"list-inline-item\"><a href=\"https://twitter.com/themefisher\"><i class=\"icofont-twitter\"></i></a></li>
              <li class=\"list-inline-item\"><a href=\"https://www.pinterest.com/themefisher/\"><i class=\"icofont-linkedin\"></i></a></li>
            </ul>
          </div>
        </div>
        <div class=\"col-lg-2 col-md-6 col-sm-6\">
          <div class=\"widget mb-5 mb-lg-0\">
            <h4 class=\"text-capitalize mb-3\">Department</h4>
            <div class=\"divider mb-4\"></div>
            <ul class=\"list-unstyled footer-menu lh-35\">
              <li><a href=\"#!\">Surgery</a></li>
              <li><a href=\"#!\">Women's Health</a></li>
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

  <!-- Essential Scripts -->
  <script src=\"";
        // line 225
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/jquery/jquery.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 226
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/bootstrap/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 227
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/slick-carousel/slick/slick.min.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 228
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/shuffle/shuffle.min.js"), "html", null, true);
        yield "\"></script>
  <script src=\"";
        // line 229
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/js/script.js"), "html", null, true);
        yield "\"></script>
</body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 75
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 76
        yield "    <div class=\"card card-default\">
      <div class=\"card-header card-header-border-bottom\">
        <h2>Formulaire d'Inscription à la Formation</h2>
      </div>
      <div class=\"card-body\">
        ";
        // line 81
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 81, $this->source); })()), 'form_start', ["action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_inscription_formation", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 81, $this->source); })()), "id", [], "any", false, false, false, 81)]), "attr" => ["novalidate" => "novalidate"]]);
        yield "

        <!-- Formation -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Formation :</label>
          <div class=\"col-sm-9\">
            ";
        // line 87
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["formationName"]) || array_key_exists("formationName", $context) ? $context["formationName"] : (function () { throw new RuntimeError('Variable "formationName" does not exist.', 87, $this->source); })()), "html", null, true);
        yield "
          </div>
        </div>

        <!-- Nom -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">";
        // line 93
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 93, $this->source); })()), "nom", [], "any", false, false, false, 93), 'label');
        yield "</label>
          <div class=\"col-sm-9\">
            ";
        // line 95
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 95, $this->source); })()), "nom", [], "any", false, false, false, 95), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 96
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 96, $this->source); })()), "nom", [], "any", false, false, false, 96), 'errors');
        yield "
          </div>
        </div>

        <!-- Prénom -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">";
        // line 102
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 102, $this->source); })()), "prenom", [], "any", false, false, false, 102), 'label');
        yield "</label>
          <div class=\"col-sm-9\">
            ";
        // line 104
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 104, $this->source); })()), "prenom", [], "any", false, false, false, 104), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 105
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 105, $this->source); })()), "prenom", [], "any", false, false, false, 105), 'errors');
        yield "
          </div>
        </div>

        <!-- Email -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">";
        // line 111
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 111, $this->source); })()), "email", [], "any", false, false, false, 111), 'label');
        yield "</label>
          <div class=\"col-sm-9\">
            ";
        // line 113
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 113, $this->source); })()), "email", [], "any", false, false, false, 113), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 114
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 114, $this->source); })()), "email", [], "any", false, false, false, 114), 'errors');
        yield "
          </div>
        </div>

        <!-- Téléphone -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">";
        // line 120
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 120, $this->source); })()), "telephone", [], "any", false, false, false, 120), 'label');
        yield "</label>
          <div class=\"col-sm-9\">
            ";
        // line 122
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 122, $this->source); })()), "telephone", [], "any", false, false, false, 122), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 123
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 123, $this->source); })()), "telephone", [], "any", false, false, false, 123), 'errors');
        yield "
          </div>
        </div>

        <!-- Boutons -->
        <div class=\"form-group row\">
          <div class=\"col-sm-12 text-right\">
            <button type=\"submit\" class=\"btn btn-primary\">Confirmer</button>
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 131
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste_front");
        yield "'\">Annuler</button>
          </div>
        </div>

        ";
        // line 135
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 135, $this->source); })()), 'form_end');
        yield "
      </div>
    </div>
  ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "inscription_formation/InscritFormationFronte.html.twig";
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
        return array (  397 => 135,  390 => 131,  379 => 123,  375 => 122,  370 => 120,  361 => 114,  357 => 113,  352 => 111,  343 => 105,  339 => 104,  334 => 102,  325 => 96,  321 => 95,  316 => 93,  307 => 87,  298 => 81,  291 => 76,  278 => 75,  264 => 229,  260 => 228,  256 => 227,  252 => 226,  248 => 225,  167 => 147,  157 => 139,  155 => 75,  137 => 60,  132 => 58,  122 => 51,  118 => 50,  88 => 23,  82 => 20,  78 => 19,  74 => 18,  70 => 17,  64 => 14,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\">
<head>
  <!-- Basic Page Needs -->
  <meta charset=\"utf-8\">
  <title>Novena - Health Care &amp; Medical Template</title>
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"{{ asset('front-office/images/favicon.png') }}\">

  <!-- Essential stylesheets -->
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/bootstrap/bootstrap.min.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/icofont/icofont.min.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/slick-carousel/slick/slick.css') }}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/slick-carousel/slick/slick-theme.css') }}\">

  <!-- Main Stylesheet -->
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/css/style.css') }}\">
</head>

<body id=\"top\">
  <header>
    <div class=\"header-top-bar\">
      <div class=\"container\">
        <div class=\"row align-items-center\">
          <div class=\"col-lg-6\">
            <ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
              <li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>support@novena.com</a></li>
              <li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA</li>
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
        <a class=\"navbar-brand\" href=\"{{ path('app_front') }}\">
          <img src=\"{{ asset('front-office/images/logo.png') }}\" alt=\"\" class=\"img-fluid\">
        </a>
        <button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\" aria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
          <span class=\"icofont-navigation-menu\"></span>
        </button>
        <div class=\"collapse navbar-collapse\" id=\"navbarmain\">
          <ul class=\"navbar-nav ml-auto\">
            <li class=\"nav-item active\"><a class=\"nav-link\" href=\"{{ path('app_front') }}\">Home</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">About</a></li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"{{ path('app_formation_liste_front') }}\">Formations</a></li>
            <li class=\"nav-item dropdown\">
              <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown02\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Department <i class=\"icofont-thin-down\"></i></a>
              <ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
                <li><a class=\"dropdown-item\" href=\"#\">Departments</a></li>
                <li><a class=\"dropdown-item\" href=\"#\">Department Single</a></li>
              </ul>
            </li>
            <li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  {% block body %}
    <div class=\"card card-default\">
      <div class=\"card-header card-header-border-bottom\">
        <h2>Formulaire d'Inscription à la Formation</h2>
      </div>
      <div class=\"card-body\">
        {{ form_start(form, {'action': path('app_inscription_formation', {'id': formation.id}), 'attr': {'novalidate': 'novalidate'}}) }}

        <!-- Formation -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Formation :</label>
          <div class=\"col-sm-9\">
            {{ formationName }}
          </div>
        </div>

        <!-- Nom -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.nom) }}</label>
          <div class=\"col-sm-9\">
            {{ form_widget(form.nom, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(form.nom) }}
          </div>
        </div>

        <!-- Prénom -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.prenom) }}</label>
          <div class=\"col-sm-9\">
            {{ form_widget(form.prenom, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(form.prenom) }}
          </div>
        </div>

        <!-- Email -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.email) }}</label>
          <div class=\"col-sm-9\">
            {{ form_widget(form.email, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(form.email) }}
          </div>
        </div>

        <!-- Téléphone -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.telephone) }}</label>
          <div class=\"col-sm-9\">
            {{ form_widget(form.telephone, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(form.telephone) }}
          </div>
        </div>

        <!-- Boutons -->
        <div class=\"form-group row\">
          <div class=\"col-sm-12 text-right\">
            <button type=\"submit\" class=\"btn btn-primary\">Confirmer</button>
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='{{ path('app_formation_liste_front') }}'\">Annuler</button>
          </div>
        </div>

        {{ form_end(form) }}
      </div>
    </div>
  {% endblock %}

  <!-- Footer -->
  <footer class=\"footer section gray-bg\">
    <div class=\"container\">
      <div class=\"row\">
        <div class=\"col-lg-4 mr-auto col-sm-6\">
          <div class=\"widget mb-5 mb-lg-0\">
            <div class=\"logo mb-4\">
              <img src=\"{{ asset('front-office/images/logo.png') }}\" alt=\"\" class=\"img-fluid\">
            </div>
            <p>Tempora dolorem voluptatum nam vero assumenda voluptate, facilis ad eos obcaecati tenetur veritatis eveniet distinctio possimus.</p>
            <ul class=\"list-inline footer-socials mt-4\">
              <li class=\"list-inline-item\"><a href=\"https://www.facebook.com/themefisher\"><i class=\"icofont-facebook\"></i></a></li>
              <li class=\"list-inline-item\"><a href=\"https://twitter.com/themefisher\"><i class=\"icofont-twitter\"></i></a></li>
              <li class=\"list-inline-item\"><a href=\"https://www.pinterest.com/themefisher/\"><i class=\"icofont-linkedin\"></i></a></li>
            </ul>
          </div>
        </div>
        <div class=\"col-lg-2 col-md-6 col-sm-6\">
          <div class=\"widget mb-5 mb-lg-0\">
            <h4 class=\"text-capitalize mb-3\">Department</h4>
            <div class=\"divider mb-4\"></div>
            <ul class=\"list-unstyled footer-menu lh-35\">
              <li><a href=\"#!\">Surgery</a></li>
              <li><a href=\"#!\">Women's Health</a></li>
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

  <!-- Essential Scripts -->
  <script src=\"{{ asset('front-office/plugins/jquery/jquery.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/bootstrap/bootstrap.min.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/slick-carousel/slick/slick.min.js') }}\"></script>
  <script src=\"{{ asset('front-office/plugins/shuffle/shuffle.min.js') }}\"></script>
  <script src=\"{{ asset('front-office/js/script.js') }}\"></script>
</body>
</html>", "inscription_formation/InscritFormationFronte.html.twig", "/Users/elatebourbi/Desktop/pidev/formation/templates/inscription_formation/InscritFormationFronte.html.twig");
    }
}
