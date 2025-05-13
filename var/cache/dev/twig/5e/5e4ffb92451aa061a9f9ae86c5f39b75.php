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

/* basefront.html.twig */
class __TwigTemplate_ec6c08b4b9f89231a80aea07543a33a2 extends Template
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
            'title' => [$this, 'block_title'],
            'css' => [$this, 'block_css'],
            'body' => [$this, 'block_body'],
            'js' => [$this, 'block_js'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "basefront.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "basefront.html.twig"));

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

  <!-- Basic Page Needs
  ================================================== -->
  <meta charset=\"utf-8\">
  <title>";
        // line 16
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>

  <!-- Mobile Specific Metas
  ================================================== -->
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- theme meta -->
  <meta name=\"theme-name\" content=\"innovahealth\" />

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/front-office/images/favicon.png"), "html", null, true);
        yield "\" />
";
        // line 31
        yield from $this->unwrap()->yieldBlock('css', $context, $blocks);
        // line 46
        yield "
</head>

<body id=\"top\">

<header>
\t<div class=\"header-top-bar\">
\t\t<div class=\"container\">
\t\t\t<div class=\"row align-items-center\">
\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t<ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
\t\t\t\t\t\t<li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>Aide@InnovaHealth.com</a></li>
\t\t\t\t\t\t<li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA </li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t<div class=\"text-lg-right top-right-bar mt-2 mt-lg-0\">
\t\t\t\t\t\t<a href=\"tel:+23-345-67890\">
\t\t\t\t\t\t\t<span>Call Now : </span>
\t\t\t\t\t\t\t<span class=\"h4\">+216-90-229-350</span>
\t\t\t\t\t\t</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
\t<nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
\t\t<div class=\"container\">
        <div class=\"row align-items-center\">
            <div class=\"col-lg-3\">
                
                    <img src=\"";
        // line 77
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/logo1.png"), "html", null, true);
        yield "\" alt=\"Logo\" class=\"img-fluid\">
                </a>
            </div>
            <div class=\"col-lg-6 col-md-10 \">
                <div class=\"appoinment-wrap mt-5 mt-lg-0\">

\t\t\t<button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
\t\t\t\taria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
\t\t\t\t<span class=\"icofont-navigation-menu\"></span>
\t\t\t</button>

\t\t\t<div class=\"collapse navbar-collapse\" id=\"navbarmain\">
\t\t\t\t<ul class=\"navbar-nav ml-auto\">
\t\t\t\t\t<li class=\"nav-item active\"><a class=\"nav-link\" href=\"#\">Home</a></li>
\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">About</a></li>
\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"";
        // line 92
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste_front");
        yield "\">Formations</a></li>

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown02\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Departement <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Departement</a></li>

                    
\t\t\t\t\t\t\t<li class=\"dropdown dropdown-submenu dropright\">
\t\t\t\t\t\t\t\t<a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0301\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Submenu</a>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0301\">
\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Submenu 01</a></li>
\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Submenu 02</a></li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown03\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Doctors <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown03\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Doctors</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Doctor Single</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Appoinment</a></li>

\t\t\t\t\t\t\t<li class=\"dropdown dropdown-submenu dropleft\">
\t\t\t\t\t\t\t\t<a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0501\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0501\">
\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Submenu 01</a></li>
\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Submenu 02</a></li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Blog <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Blog with Sidebar</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Blog Single</a></li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Contact</a></li>
\t\t\t    <li class=\"dropdown notifications-menu custom-dropdown\" style=\"position: relative;\">
    <button class=\"notify-toggler\" id=\"notifyBtn\">
        <i class=\"mdi mdi-bell-outline\"></i>
    </button>

    <div class=\"card card-default dropdown-notify dropdown-menu-right mb-0\" 
         id=\"notificationMenu\" 
         style=\"display: none; position: absolute; top: 100%; right: 0; z-index: 1000; background: white; border: 1px solid #ccc; border-radius: 5px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);\">
        <div class=\"tab-content\" id=\"myTabContent3\">
            <div class=\"tab-pane fade show active\" id=\"home2\" role=\"tabpanel\" aria-labelledby=\"home2-tab\">
                <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px; overflow-y: auto;\">
                    ";
        // line 150
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["notifications"]) || array_key_exists("notifications", $context) ? $context["notifications"] : (function () { throw new RuntimeError('Variable "notifications" does not exist.', 150, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["notif"]) {
            // line 151
            yield "                    <li>
                        <a href=\"javascript:void(0)\" class=\"media media-message media-notification\">
                            <div class=\"media-body d-flex justify-content-between\">
                                <div class=\"message-contents\">
                                    <p class=\"last-msg\">";
            // line 155
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["notif"], "message", [], "any", false, false, false, 155), "html", null, true);
            yield "</p>
                                    <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> ";
            // line 157
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["notif"], "date", [], "any", false, false, false, 157), "d/m/Y"), "html", null, true);
            yield "
                                    </span>
                                </div>
                            </div>
                        </a>
                    </li>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['notif'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 164
        yield "                </ul>
            </div>
        </div>
    </div>
</li>

<script>
    document.addEventListener(\"DOMContentLoaded\", function () {
        var notifyBtn = document.getElementById(\"notifyBtn\");
        var notificationMenu = document.getElementById(\"notificationMenu\");

        notifyBtn.addEventListener(\"click\", function (event) {
            event.stopPropagation(); // Empêche la propagation immédiate

            // Ajout d'un léger délai pour éviter la fermeture instantanée
            setTimeout(function () {
                notificationMenu.style.display = (notificationMenu.style.display === \"none\" || notificationMenu.style.display === \"\") ? \"block\" : \"none\";
            }, 100);
        });

        // Fermer le menu si on clique ailleurs
        document.addEventListener(\"click\", function (event) {
            if (!notificationMenu.contains(event.target) && event.target !== notifyBtn) {
                notificationMenu.style.display = \"none\";
            }
        });

        // Empêche la fermeture lorsqu'on clique à l'intérieur du menu
        notificationMenu.addEventListener(\"click\", function (event) {
            event.stopPropagation();
        });
    });
</script>



\t\t\t\t\t
\t\t\t\t</ul>
\t\t\t</div>
\t\t
\t\t</div>
\t</nav>
</header>


<!-- Slider Start -->
<section class=\"banner\">
\t<div class=\"container\">
\t\t<div class=\"row\">
\t\t\t<div class=\"col-lg-6 col-md-12 col-xl-7\">
\t\t\t\t<div class=\"block\">
\t\t\t\t\t<div class=\"divider mb-3\"></div>
\t\t\t\t\t<span class=\"text-uppercase text-sm letter-spacing \">Total Health care solution</span>
\t\t\t\t\t<h1 class=\"mb-3 mt-3\">Your most trusted health partner</h1>
\t\t\t\t\t
\t\t\t\t\t<p class=\"mb-4 pr-5\">A repudiandae ipsam labore ipsa voluptatum quidem quae laudantium quisquam aperiam maiores sunt fugit, deserunt rem suscipit placeat.</p>
\t\t\t\t\t<div class=\"btn-container \">
\t\t\t\t\t\t<a href=\"#\" target=\"_blank\" class=\"btn btn-main-2 btn-icon btn-round-full\">Make appoinment <i class=\"icofont-simple-right ml-2  \"></i></a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</section>
<section class=\"features\">
\t<div class=\"container\">
\t\t<div class=\"row\">
\t\t\t<div class=\"col-lg-12\">
\t\t\t\t<div class=\"feature-block d-lg-flex\">
\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t<i class=\"icofont-surgeon-alt\"></i>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<span>24 Hours Service</span>
\t\t\t\t\t\t<h4 class=\"mb-3\">Online Appoinment</h4>
\t\t\t\t\t\t<p class=\"mb-4\">Get ALl time support for emergency.We have introduced the principle of family medicine.</p>
\t\t\t\t\t\t<a href=\"#\" class=\"btn btn-main btn-round-full\">Make a appoinment</a>
\t\t\t\t\t</div>
\t\t\t\t
\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t<i class=\"icofont-ui-clock\"></i>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<span>Timing schedule</span>
\t\t\t\t\t\t<h4 class=\"mb-3\">Working Hours</h4>
\t\t\t\t\t\t<ul class=\"w-hours list-unstyled\">
\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Sun - Wed : <span>8:00 - 17:00</span></li>
\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Thu - Fri : <span>9:00 - 17:00</span></li>
\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Sat - sun : <span>10:00 - 17:00</span></li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</div>
\t\t\t\t
\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t<i class=\"icofont-support\"></i>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<span>Emegency Cases</span>
\t\t\t\t\t\t<h4 class=\"mb-3\">1-800-700-6200</h4>
\t\t\t\t\t\t<p>Get ALl time support for emergency.We have introduced the principle of family medicine.Get Conneted with us for any urgency .</p>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</section>


<section class=\"section about\">
\t<div class=\"container\">
\t\t<div class=\"row align-items-center\">
\t\t\t<div class=\"col-lg-4 col-sm-6\">
\t\t\t\t<div class=\"about-img\">
\t\t\t\t\t<img src=\"";
        // line 276
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/img-1.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t<img src=\"";
        // line 277
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/img-2.jpg"), "html", null, true);
        yield "\"alt=\"\" class=\"img-fluid mt-4\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-4 col-sm-6\">
\t\t\t\t<div class=\"about-img mt-4 mt-lg-0\">
\t\t\t\t\t<img src=\"";
        // line 282
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/img-3.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-4\">
\t\t\t\t<div class=\"about-content pl-4 mt-4 mt-lg-0\">
\t\t\t\t\t<h2 class=\"title-color\">Personal care <br>& healthy living</h2>
\t\t\t\t\t<p class=\"mt-4 mb-5\">We provide best leading medicle service Nulla perferendis veniam deleniti ipsum officia dolores repellat laudantium obcaecati neque.</p>

\t\t\t\t\t<a href=\"#\" class=\"btn btn-main-2 btn-round-full btn-icon\">Services<i class=\"icofont-simple-right ml-3\"></i></a>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</section>
<section class=\"cta-section \">
\t<div class=\"container\">
\t\t";
        // line 298
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 301
        yield "\t</div>
</section>
<section class=\"section clients\">
\t<div class=\"container\">
\t\t<div class=\"row justify-content-center\">
\t\t\t<div class=\"col-lg-7\">
\t\t\t\t<div class=\"section-title text-center\">
\t\t\t\t\t<h2>Partners who support us</h2>
\t\t\t\t\t<div class=\"divider mx-auto my-4\"></div>
\t\t\t\t\t<p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

\t<div class=\"container\">
\t\t<div class=\"row clients-logo\">
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 320
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/1.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 325
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/2.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 330
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/3.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 335
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/4.png"), "html", null, true);
        yield "\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 340
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/5.png"), "html", null, true);
        yield "\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 345
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/6.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 350
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/3.png"), "html", null, true);
        yield "\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 355
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/4.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 360
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/5.png"), "html", null, true);
        yield "\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"";
        // line 365
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/about/6.png"), "html", null, true);
        yield "\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</section>
<!-- footer Start -->
<footer class=\"footer section gray-bg\">
\t<div class=\"container\">
\t\t<div class=\"row\">
\t\t\t<div class=\"col-lg-4 mr-auto col-sm-6\">
\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t
\t\t\t\t\t<div class=\"logo mb-4\">
\t\t\t\t\t\t<img src=\"";
        // line 379
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/images/logo1.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t</div>
\t\t\t\t\t<p>Tempora dolorem voluptatum nam vero assumenda voluptate, facilis ad eos obcaecati tenetur veritatis eveniet distinctio possimus.</p>

\t\t\t\t\t<ul class=\"list-inline footer-socials mt-4\">
\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t<a href=\"https://www.facebook.com/themefisher\"><i class=\"icofont-facebook\"></i></a>
\t\t\t\t\t\t</li>
\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t<a href=\"https://twitter.com/themefisher\"><i class=\"icofont-twitter\"></i></a>
\t\t\t\t\t\t</li>
\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t<a href=\"https://www.pinterest.com/themefisher/\"><i class=\"icofont-linkedin\"></i></a>
\t\t\t\t\t\t</li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"col-lg-2 col-md-6 col-sm-6\">
\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Department</h4>
\t\t\t\t\t<div class=\"divider mb-4\"></div>

\t\t\t\t\t<ul class=\"list-unstyled footer-menu lh-35\">
\t\t\t\t\t\t<li><a href=\"#!\">Surgery </a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Wome's Health</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Radiology</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Cardioc</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Medicine</a></li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"col-lg-2 col-md-6 col-sm-6\">
\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Support</h4>
\t\t\t\t\t<div class=\"divider mb-4\"></div>

\t\t\t\t\t<ul class=\"list-unstyled footer-menu lh-35\">
\t\t\t\t\t\t<li><a href=\"#!\">Terms & Conditions</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Privacy Policy</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Company Support </a></li>
\t\t\t\t\t\t<li><a href=\"#!\">FAQuestions</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Company Licence</a></li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t<div class=\"widget widget-contact mb-5 mb-lg-0\">
\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Get in Touch</h4>
\t\t\t\t\t<div class=\"divider mb-4\"></div>

\t\t\t\t\t<div class=\"footer-contact-block mb-4\">
\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t<i class=\"icofont-email mr-3\"></i>
\t\t\t\t\t\t\t<span class=\"h6 mb-0\">Support Available for 24/7</span>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<h4 class=\"mt-2\"><a href=\"mailto:support@email.com\">Support@email.com</a></h4>
\t\t\t\t\t</div>

\t\t\t\t\t<div class=\"footer-contact-block\">
\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t<i class=\"icofont-support mr-3\"></i>
\t\t\t\t\t\t\t<span class=\"h6 mb-0\">Mon to Fri : 08:30 - 18:00</span>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<h4 class=\"mt-2\"><a href=\"tel:+23-345-67890\">+23-456-6588</a></h4>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>

\t\t<div class=\"footer-btm py-4 mt-5\">
\t\t\t<div class=\"row align-items-center justify-content-between\">
\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t<div class=\"copyright\">
\t\t\t\t\t\tCopyright &copy; 2021, Designed &amp; Developed by <a href=\"https://themefisher.com/\">Themefisher</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t<div class=\"subscribe-form text-lg-right mt-5 mt-lg-0\">
\t\t\t\t\t\t<form action=\"#\" class=\"subscribe\">
\t\t\t\t\t\t\t<input type=\"text\" class=\"form-control\" placeholder=\"Your Email address\" required>
\t\t\t\t\t\t\t<button type=\"submit\" class=\"btn btn-main-2 btn-round-full\">Subscribe</button>
\t\t\t\t\t\t</form>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"row\">
\t\t\t\t<div class=\"col-lg-4\">
\t\t\t\t\t<a class=\"backtop scroll-top-to\" href=\"#top\">
\t\t\t\t\t\t<i class=\"icofont-long-arrow-up\"></i>
\t\t\t\t\t</a>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</footer>

   
";
        // line 480
        yield from $this->unwrap()->yieldBlock('js', $context, $blocks);
        // line 525
        yield "  </body>
  </html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 16
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Innova Health";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 31
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_css(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "css"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "css"));

        // line 32
        yield "  <!-- 
  Essential stylesheets
  =====================================-->
  <link rel=\"stylesheet\" href=\"";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/bootstrap/bootstrap.min.css"), "html", null, true);
        yield "\">
  <link rel=\"stylesheet\" href=\"";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/icofont/icofont.min.css"), "html", null, true);
        yield "\">
  <link rel=\"stylesheet\" href=\"";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/slick-carousel/slick/slick.css"), "html", null, true);
        yield "\">
  <link rel=\"stylesheet\" href=\"";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/slick-carousel/slick/slick-theme.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css\">


  <!-- Main Stylesheet -->
  <link rel=\"stylesheet\" href=\"";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/css/style.css"), "html", null, true);
        yield "\">
  <link rel=\"stylesheet\" href=\"";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/css/boutton.css"), "html", null, true);
        yield "\">
  ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 298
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

        // line 299
        yield "
\t\t";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 480
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_js(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "js"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "js"));

        // line 481
        yield "    <!-- 
    Essential Scripts
    =====================================-->
    <script src=\"";
        // line 484
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/jquery/jquery.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 485
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/bootstrap/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 486
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/slick-carousel/slick/slick.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 487
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/shuffle/shuffle.min.js"), "html", null, true);
        yield "\"></script>

    <!-- Google Map -->
    <script src=\"https://maps.googleapis.com/maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA\"></script>
    <script src=\"";
        // line 491
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("front-office/plugins/google-map/gmap.js"), "html", null, true);
        yield "\"></script>
    
    <script src=\"js/script.js\"></script>
\t<script src=\"";
        // line 494
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 495
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 496
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
 
    <script src=\"";
        // line 498
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 499
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/chart.js"), "html", null, true);
        yield "\"></script>

    
    

    <script src=\"";
        // line 504
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 505
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 506
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/vector-map.js"), "html", null, true);
        yield "\"></script>

    <script src=\"";
        // line 508
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 509
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 510
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/date-range.js"), "html", null, true);
        yield "\"></script>

    

    
    
    
    

    <script src=\"";
        // line 519
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>

    <script src=\"";
        // line 521
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 522
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 523
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>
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
        return "basefront.html.twig";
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
        return array (  825 => 523,  821 => 522,  817 => 521,  812 => 519,  800 => 510,  796 => 509,  792 => 508,  787 => 506,  783 => 505,  779 => 504,  771 => 499,  767 => 498,  762 => 496,  758 => 495,  754 => 494,  748 => 491,  741 => 487,  737 => 486,  733 => 485,  729 => 484,  724 => 481,  711 => 480,  699 => 299,  686 => 298,  673 => 44,  669 => 43,  661 => 38,  657 => 37,  653 => 36,  649 => 35,  644 => 32,  631 => 31,  608 => 16,  595 => 525,  593 => 480,  489 => 379,  472 => 365,  464 => 360,  456 => 355,  448 => 350,  440 => 345,  432 => 340,  424 => 335,  416 => 330,  408 => 325,  400 => 320,  379 => 301,  377 => 298,  358 => 282,  350 => 277,  346 => 276,  232 => 164,  219 => 157,  214 => 155,  208 => 151,  204 => 150,  143 => 92,  125 => 77,  92 => 46,  90 => 31,  86 => 30,  69 => 16,  52 => 1,);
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

  <!-- Basic Page Needs
  ================================================== -->
  <meta charset=\"utf-8\">
  <title>{% block title %}Innova Health{% endblock %}</title>

  <!-- Mobile Specific Metas
  ================================================== -->
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">

  <!-- theme meta -->
  <meta name=\"theme-name\" content=\"innovahealth\" />

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"{{ asset('front-office/front-office/images/favicon.png')}}\" />
{% block css%}
  <!-- 
  Essential stylesheets
  =====================================-->
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/bootstrap/bootstrap.min.css')}}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/icofont/icofont.min.css')}}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/slick-carousel/slick/slick.css')}}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/plugins/slick-carousel/slick/slick-theme.css')}}\">
<link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css\">


  <!-- Main Stylesheet -->
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/css/style.css')}}\">
  <link rel=\"stylesheet\" href=\"{{ asset('front-office/css/boutton.css')}}\">
  {% endblock %}

</head>

<body id=\"top\">

<header>
\t<div class=\"header-top-bar\">
\t\t<div class=\"container\">
\t\t\t<div class=\"row align-items-center\">
\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t<ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
\t\t\t\t\t\t<li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>Aide@InnovaHealth.com</a></li>
\t\t\t\t\t\t<li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA </li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t<div class=\"text-lg-right top-right-bar mt-2 mt-lg-0\">
\t\t\t\t\t\t<a href=\"tel:+23-345-67890\">
\t\t\t\t\t\t\t<span>Call Now : </span>
\t\t\t\t\t\t\t<span class=\"h4\">+216-90-229-350</span>
\t\t\t\t\t\t</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
\t<nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
\t\t<div class=\"container\">
        <div class=\"row align-items-center\">
            <div class=\"col-lg-3\">
                
                    <img src=\"{{ asset('front-office/images/logo1.png') }}\" alt=\"Logo\" class=\"img-fluid\">
                </a>
            </div>
            <div class=\"col-lg-6 col-md-10 \">
                <div class=\"appoinment-wrap mt-5 mt-lg-0\">

\t\t\t<button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
\t\t\t\taria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
\t\t\t\t<span class=\"icofont-navigation-menu\"></span>
\t\t\t</button>

\t\t\t<div class=\"collapse navbar-collapse\" id=\"navbarmain\">
\t\t\t\t<ul class=\"navbar-nav ml-auto\">
\t\t\t\t\t<li class=\"nav-item active\"><a class=\"nav-link\" href=\"#\">Home</a></li>
\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">About</a></li>
\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"{{ path('app_formation_liste_front') }}\">Formations</a></li>

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown02\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Departement <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Departement</a></li>

                    
\t\t\t\t\t\t\t<li class=\"dropdown dropdown-submenu dropright\">
\t\t\t\t\t\t\t\t<a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0301\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Submenu</a>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0301\">
\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Submenu 01</a></li>
\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Submenu 02</a></li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown03\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Doctors <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown03\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Doctors</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Doctor Single</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Appoinment</a></li>

\t\t\t\t\t\t\t<li class=\"dropdown dropdown-submenu dropleft\">
\t\t\t\t\t\t\t\t<a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0501\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0501\">
\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Submenu 01</a></li>
\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Submenu 02</a></li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Blog <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Blog with Sidebar</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"#\">Blog Single</a></li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Contact</a></li>
\t\t\t    <li class=\"dropdown notifications-menu custom-dropdown\" style=\"position: relative;\">
    <button class=\"notify-toggler\" id=\"notifyBtn\">
        <i class=\"mdi mdi-bell-outline\"></i>
    </button>

    <div class=\"card card-default dropdown-notify dropdown-menu-right mb-0\" 
         id=\"notificationMenu\" 
         style=\"display: none; position: absolute; top: 100%; right: 0; z-index: 1000; background: white; border: 1px solid #ccc; border-radius: 5px; box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);\">
        <div class=\"tab-content\" id=\"myTabContent3\">
            <div class=\"tab-pane fade show active\" id=\"home2\" role=\"tabpanel\" aria-labelledby=\"home2-tab\">
                <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px; overflow-y: auto;\">
                    {% for notif in notifications %}
                    <li>
                        <a href=\"javascript:void(0)\" class=\"media media-message media-notification\">
                            <div class=\"media-body d-flex justify-content-between\">
                                <div class=\"message-contents\">
                                    <p class=\"last-msg\">{{ notif.message }}</p>
                                    <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> {{ notif.date|date('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </li>
                    {% endfor %}
                </ul>
            </div>
        </div>
    </div>
</li>

<script>
    document.addEventListener(\"DOMContentLoaded\", function () {
        var notifyBtn = document.getElementById(\"notifyBtn\");
        var notificationMenu = document.getElementById(\"notificationMenu\");

        notifyBtn.addEventListener(\"click\", function (event) {
            event.stopPropagation(); // Empêche la propagation immédiate

            // Ajout d'un léger délai pour éviter la fermeture instantanée
            setTimeout(function () {
                notificationMenu.style.display = (notificationMenu.style.display === \"none\" || notificationMenu.style.display === \"\") ? \"block\" : \"none\";
            }, 100);
        });

        // Fermer le menu si on clique ailleurs
        document.addEventListener(\"click\", function (event) {
            if (!notificationMenu.contains(event.target) && event.target !== notifyBtn) {
                notificationMenu.style.display = \"none\";
            }
        });

        // Empêche la fermeture lorsqu'on clique à l'intérieur du menu
        notificationMenu.addEventListener(\"click\", function (event) {
            event.stopPropagation();
        });
    });
</script>



\t\t\t\t\t
\t\t\t\t</ul>
\t\t\t</div>
\t\t
\t\t</div>
\t</nav>
</header>


<!-- Slider Start -->
<section class=\"banner\">
\t<div class=\"container\">
\t\t<div class=\"row\">
\t\t\t<div class=\"col-lg-6 col-md-12 col-xl-7\">
\t\t\t\t<div class=\"block\">
\t\t\t\t\t<div class=\"divider mb-3\"></div>
\t\t\t\t\t<span class=\"text-uppercase text-sm letter-spacing \">Total Health care solution</span>
\t\t\t\t\t<h1 class=\"mb-3 mt-3\">Your most trusted health partner</h1>
\t\t\t\t\t
\t\t\t\t\t<p class=\"mb-4 pr-5\">A repudiandae ipsam labore ipsa voluptatum quidem quae laudantium quisquam aperiam maiores sunt fugit, deserunt rem suscipit placeat.</p>
\t\t\t\t\t<div class=\"btn-container \">
\t\t\t\t\t\t<a href=\"#\" target=\"_blank\" class=\"btn btn-main-2 btn-icon btn-round-full\">Make appoinment <i class=\"icofont-simple-right ml-2  \"></i></a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</section>
<section class=\"features\">
\t<div class=\"container\">
\t\t<div class=\"row\">
\t\t\t<div class=\"col-lg-12\">
\t\t\t\t<div class=\"feature-block d-lg-flex\">
\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t<i class=\"icofont-surgeon-alt\"></i>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<span>24 Hours Service</span>
\t\t\t\t\t\t<h4 class=\"mb-3\">Online Appoinment</h4>
\t\t\t\t\t\t<p class=\"mb-4\">Get ALl time support for emergency.We have introduced the principle of family medicine.</p>
\t\t\t\t\t\t<a href=\"#\" class=\"btn btn-main btn-round-full\">Make a appoinment</a>
\t\t\t\t\t</div>
\t\t\t\t
\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t<i class=\"icofont-ui-clock\"></i>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<span>Timing schedule</span>
\t\t\t\t\t\t<h4 class=\"mb-3\">Working Hours</h4>
\t\t\t\t\t\t<ul class=\"w-hours list-unstyled\">
\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Sun - Wed : <span>8:00 - 17:00</span></li>
\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Thu - Fri : <span>9:00 - 17:00</span></li>
\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Sat - sun : <span>10:00 - 17:00</span></li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</div>
\t\t\t\t
\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t<i class=\"icofont-support\"></i>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<span>Emegency Cases</span>
\t\t\t\t\t\t<h4 class=\"mb-3\">1-800-700-6200</h4>
\t\t\t\t\t\t<p>Get ALl time support for emergency.We have introduced the principle of family medicine.Get Conneted with us for any urgency .</p>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</section>


<section class=\"section about\">
\t<div class=\"container\">
\t\t<div class=\"row align-items-center\">
\t\t\t<div class=\"col-lg-4 col-sm-6\">
\t\t\t\t<div class=\"about-img\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/img-1.jpg')}}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/img-2.jpg')}}\"alt=\"\" class=\"img-fluid mt-4\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-4 col-sm-6\">
\t\t\t\t<div class=\"about-img mt-4 mt-lg-0\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/img-3.jpg')}}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-4\">
\t\t\t\t<div class=\"about-content pl-4 mt-4 mt-lg-0\">
\t\t\t\t\t<h2 class=\"title-color\">Personal care <br>& healthy living</h2>
\t\t\t\t\t<p class=\"mt-4 mb-5\">We provide best leading medicle service Nulla perferendis veniam deleniti ipsum officia dolores repellat laudantium obcaecati neque.</p>

\t\t\t\t\t<a href=\"#\" class=\"btn btn-main-2 btn-round-full btn-icon\">Services<i class=\"icofont-simple-right ml-3\"></i></a>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</section>
<section class=\"cta-section \">
\t<div class=\"container\">
\t\t{% block body %}

\t\t{% endblock %}
\t</div>
</section>
<section class=\"section clients\">
\t<div class=\"container\">
\t\t<div class=\"row justify-content-center\">
\t\t\t<div class=\"col-lg-7\">
\t\t\t\t<div class=\"section-title text-center\">
\t\t\t\t\t<h2>Partners who support us</h2>
\t\t\t\t\t<div class=\"divider mx-auto my-4\"></div>
\t\t\t\t\t<p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

\t<div class=\"container\">
\t\t<div class=\"row clients-logo\">
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/1.png')}}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/2.png')}}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/3.png')}}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/4.png')}}\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/5.png')}}\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/6.png')}}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/3.png')}}\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/4.png')}}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/5.png')}}\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t\t<div class=\"col-lg-2\">
\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t<img src=\"{{ asset('front-office/images/about/6.png')}}\"alt=\"\" class=\"img-fluid\">
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</section>
<!-- footer Start -->
<footer class=\"footer section gray-bg\">
\t<div class=\"container\">
\t\t<div class=\"row\">
\t\t\t<div class=\"col-lg-4 mr-auto col-sm-6\">
\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t
\t\t\t\t\t<div class=\"logo mb-4\">
\t\t\t\t\t\t<img src=\"{{ asset('front-office/images/logo1.png')}}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t</div>
\t\t\t\t\t<p>Tempora dolorem voluptatum nam vero assumenda voluptate, facilis ad eos obcaecati tenetur veritatis eveniet distinctio possimus.</p>

\t\t\t\t\t<ul class=\"list-inline footer-socials mt-4\">
\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t<a href=\"https://www.facebook.com/themefisher\"><i class=\"icofont-facebook\"></i></a>
\t\t\t\t\t\t</li>
\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t<a href=\"https://twitter.com/themefisher\"><i class=\"icofont-twitter\"></i></a>
\t\t\t\t\t\t</li>
\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t<a href=\"https://www.pinterest.com/themefisher/\"><i class=\"icofont-linkedin\"></i></a>
\t\t\t\t\t\t</li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"col-lg-2 col-md-6 col-sm-6\">
\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Department</h4>
\t\t\t\t\t<div class=\"divider mb-4\"></div>

\t\t\t\t\t<ul class=\"list-unstyled footer-menu lh-35\">
\t\t\t\t\t\t<li><a href=\"#!\">Surgery </a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Wome's Health</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Radiology</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Cardioc</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Medicine</a></li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"col-lg-2 col-md-6 col-sm-6\">
\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Support</h4>
\t\t\t\t\t<div class=\"divider mb-4\"></div>

\t\t\t\t\t<ul class=\"list-unstyled footer-menu lh-35\">
\t\t\t\t\t\t<li><a href=\"#!\">Terms & Conditions</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Privacy Policy</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Company Support </a></li>
\t\t\t\t\t\t<li><a href=\"#!\">FAQuestions</a></li>
\t\t\t\t\t\t<li><a href=\"#!\">Company Licence</a></li>
\t\t\t\t\t</ul>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t<div class=\"widget widget-contact mb-5 mb-lg-0\">
\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Get in Touch</h4>
\t\t\t\t\t<div class=\"divider mb-4\"></div>

\t\t\t\t\t<div class=\"footer-contact-block mb-4\">
\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t<i class=\"icofont-email mr-3\"></i>
\t\t\t\t\t\t\t<span class=\"h6 mb-0\">Support Available for 24/7</span>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<h4 class=\"mt-2\"><a href=\"mailto:support@email.com\">Support@email.com</a></h4>
\t\t\t\t\t</div>

\t\t\t\t\t<div class=\"footer-contact-block\">
\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t<i class=\"icofont-support mr-3\"></i>
\t\t\t\t\t\t\t<span class=\"h6 mb-0\">Mon to Fri : 08:30 - 18:00</span>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<h4 class=\"mt-2\"><a href=\"tel:+23-345-67890\">+23-456-6588</a></h4>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>

\t\t<div class=\"footer-btm py-4 mt-5\">
\t\t\t<div class=\"row align-items-center justify-content-between\">
\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t<div class=\"copyright\">
\t\t\t\t\t\tCopyright &copy; 2021, Designed &amp; Developed by <a href=\"https://themefisher.com/\">Themefisher</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t<div class=\"subscribe-form text-lg-right mt-5 mt-lg-0\">
\t\t\t\t\t\t<form action=\"#\" class=\"subscribe\">
\t\t\t\t\t\t\t<input type=\"text\" class=\"form-control\" placeholder=\"Your Email address\" required>
\t\t\t\t\t\t\t<button type=\"submit\" class=\"btn btn-main-2 btn-round-full\">Subscribe</button>
\t\t\t\t\t\t</form>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>

\t\t\t<div class=\"row\">
\t\t\t\t<div class=\"col-lg-4\">
\t\t\t\t\t<a class=\"backtop scroll-top-to\" href=\"#top\">
\t\t\t\t\t\t<i class=\"icofont-long-arrow-up\"></i>
\t\t\t\t\t</a>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</footer>

   
{% block js %}
    <!-- 
    Essential Scripts
    =====================================-->
    <script src=\"{{ asset('front-office/plugins/jquery/jquery.js')}}\"></script>
    <script src=\"{{ asset('front-office/plugins/bootstrap/bootstrap.min.js')}}\"></script>
    <script src=\"{{ asset('front-office/plugins/slick-carousel/slick/slick.min.js')}}\"></script>
    <script src=\"{{ asset('front-office/plugins/shuffle/shuffle.min.js')}}\"></script>

    <!-- Google Map -->
    <script src=\"https://maps.googleapis.com/maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA\"></script>
    <script src=\"{{ asset('front-office/plugins/google-map/gmap.js')}}\"></script>
    
    <script src=\"js/script.js\"></script>
\t<script src=\"{{ asset('back-office/plugins/jquery/jquery.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/bootstrap/js/bootstrap.bundle.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/simplebar/simplebar.min.js')}}\"></script>
 
    <script src=\"{{ asset('back-office/plugins/charts/Chart.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/js/chart.js')}}\"></script>

    
    

    <script src=\"{{ asset('back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js')}}\"></script>
    <script src=\"{{ asset('back-office/js/vector-map.js')}}\"></script>

    <script src=\"{{ asset('back-office/plugins/daterangepicker/moment.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/daterangepicker/daterangepicker.js')}}\"></script>
    <script src=\"{{ asset('back-office/js/date-range.js')}}\"></script>

    

    
    
    
    

    <script src=\"{{ asset('back-office/plugins/toastr/toastr.min.js')}}\"></script>

    <script src=\"{{ asset('back-office/js/sleek.js')}}\"></script>
    <link href=\"{{ asset('back-office/options/optionswitch.css')}}\" rel=\"stylesheet\">
    <script src=\"{{ asset('back-office/options/optionswitcher.js')}}\"></script>
{% endblock %}
  </body>
  </html>
", "basefront.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\basefront.html.twig");
    }
}
