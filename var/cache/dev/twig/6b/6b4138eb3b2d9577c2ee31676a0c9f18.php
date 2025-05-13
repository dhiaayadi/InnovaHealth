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

/* Front office/verify_email.html.twig */
class __TwigTemplate_0c8c4243462339696174faad947709b1 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 2
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Front office/verify_email.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Front office/verify_email.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "Front office/verify_email.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield "Register";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 4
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

        // line 5
        yield "<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Novena - Health Care & Medical Template</title>
    <link rel=\"stylesheet\" href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/css/style.css"), "html", null, true);
        yield "\">
\t<link rel=\"stylesheet\" href=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/bootstrap/bootstrap.min.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/icofont/icofont.min.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/slick-carousel/slick/slick.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/slick-carousel/slick/slick-theme.css"), "html", null, true);
        yield "\">

<link rel=\"stylesheet\" href=\"";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/css/style.css"), "html", null, true);
        yield "\">

</head>
    <header>
        <div class=\"logo-container\">
    <div class=\"row\">
        <div class=\"col-12 text-left\">
            <img src=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/innova.png"), "html", null, true);
        yield "\" alt=\"InnovaHealth Logo\" class=\"img-fluid mb-4\" style=\"max-width: 400px;\">
        </div>
    </div>
    <div class=\"row justify-content-center\">
                <div class=\"col-lg-6 col-md-10\">
                    <div class=\"appoinment-wrap mt-5 mt-lg-0\">
\t\t\t\t\t\t<h2 class=\"mb-2 title-color\">Verifier Votre Email pour pouvoir acceder a notre site</h2>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <footer class=\"footer section gray-bg\">
    <div class=\"container\">
        <div class=\"row\">
            <div class=\"col-lg-4 mr-auto col-sm-6\">
                <div class=\"widget mb-5 mb-lg-0\">
                    <div class=\"logo mb-4\">
                        <img src=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/logo.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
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
                        <li><a href=\"#!\">Surgery </a></li>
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
                        <li><a href=\"#!\">Company Support </a></li>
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

            <div class=\"row\">
                <div class=\"col-lg-4\">
                    <a class=\"backtop scroll-top-to\" href=\"#top\">
                        <i class=\"icofont-long-arrow-up\"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 140
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 141
        yield "    

        <script src=\"";
        // line 143
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery-3.3.1.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 144
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/popper.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 145
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 146
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/owl.carousel.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 147
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.magnific-popup.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 148
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.easing.1.3.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 149
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/isotope.pkgd.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 150
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/slicknav.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 151
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.nicescroll.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 152
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/main.js"), "html", null, true);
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
        return "Front office/verify_email.html.twig";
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
        return array (  323 => 152,  319 => 151,  315 => 150,  311 => 149,  307 => 148,  303 => 147,  299 => 146,  295 => 145,  291 => 144,  287 => 143,  283 => 141,  270 => 140,  159 => 40,  138 => 22,  128 => 15,  123 => 13,  119 => 12,  115 => 11,  111 => 10,  107 => 9,  101 => 5,  88 => 4,  65 => 3,  42 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/registration/register.html.twig #}
{% extends 'base.html.twig' %}
{% block title %}Register{% endblock %}
{% block body %}
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Novena - Health Care & Medical Template</title>
    <link rel=\"stylesheet\" href=\"{{ asset('Front/css/style.css') }}\">
\t<link rel=\"stylesheet\" href=\"{{ asset('Front/plugins/bootstrap/bootstrap.min.css') }}\">
<link rel=\"stylesheet\" href=\"{{ asset('Front/plugins/icofont/icofont.min.css') }}\">
<link rel=\"stylesheet\" href=\"{{ asset('Front/plugins/slick-carousel/slick/slick.css') }}\">
<link rel=\"stylesheet\" href=\"{{ asset('Front/plugins/slick-carousel/slick/slick-theme.css') }}\">

<link rel=\"stylesheet\" href=\"{{ asset('Front/css/style.css') }}\">

</head>
    <header>
        <div class=\"logo-container\">
    <div class=\"row\">
        <div class=\"col-12 text-left\">
            <img src=\"{{ asset('Front/images/innova.png') }}\" alt=\"InnovaHealth Logo\" class=\"img-fluid mb-4\" style=\"max-width: 400px;\">
        </div>
    </div>
    <div class=\"row justify-content-center\">
                <div class=\"col-lg-6 col-md-10\">
                    <div class=\"appoinment-wrap mt-5 mt-lg-0\">
\t\t\t\t\t\t<h2 class=\"mb-2 title-color\">Verifier Votre Email pour pouvoir acceder a notre site</h2>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <footer class=\"footer section gray-bg\">
    <div class=\"container\">
        <div class=\"row\">
            <div class=\"col-lg-4 mr-auto col-sm-6\">
                <div class=\"widget mb-5 mb-lg-0\">
                    <div class=\"logo mb-4\">
                        <img src=\"{{ asset('Front/images/logo.png') }}\" alt=\"\" class=\"img-fluid\">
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
                        <li><a href=\"#!\">Surgery </a></li>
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
                        <li><a href=\"#!\">Company Support </a></li>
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

            <div class=\"row\">
                <div class=\"col-lg-4\">
                    <a class=\"backtop scroll-top-to\" href=\"#top\">
                        <i class=\"icofont-long-arrow-up\"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>
{% endblock %}
{% block javascripts %}
    

        <script src=\"{{ asset('Front/js/jquery-3.3.1.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/popper.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/bootstrap.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/owl.carousel.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/jquery.magnific-popup.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/jquery.easing.1.3.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/isotope.pkgd.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/slicknav.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/jquery.nicescroll.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/main.js') }}\"></script>
    
{% endblock %}", "Front office/verify_email.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\Front office\\verify_email.html.twig");
    }
}
