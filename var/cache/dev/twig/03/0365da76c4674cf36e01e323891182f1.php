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

/* registration/register.html.twig */
class __TwigTemplate_ba4338d800afa15cb23dd69087351278 extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/register.html.twig"));

        // line 2
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 184
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 2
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

        // line 3
        yield "<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Novena - Health Care & Medical Template</title>
    <link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/css/style.css"), "html", null, true);
        yield "\">
\t<link rel=\"stylesheet\" href=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/bootstrap/bootstrap.min.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/icofont/icofont.min.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/slick-carousel/slick/slick.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/slick-carousel/slick/slick-theme.css"), "html", null, true);
        yield "\">

<link rel=\"stylesheet\" href=\"";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/css/style.css"), "html", null, true);
        yield "\">

</head>
    <header>
       <div class=\"container\">
    <div class=\"row\">
        <div class=\"col-12 text-left\">
            <img src=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/innova.png"), "html", null, true);
        yield "\" alt=\"InnovaHealth Logo\" class=\"img-fluid mb-4\" style=\"max-width: 400px;\">
        </div>
    </div>
    <div class=\"row justify-content-center\">
                <div class=\"col-lg-6 col-md-10\">
                    <div class=\"appoinment-wrap mt-5 mt-lg-0\">
                        <h2 class=\"mb-2 title-color\">S'inscrire</h2>
                        ";
        // line 27
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 27, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "
                            ";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 28, $this->source); })()), 'errors');
        yield "
                            <div class=\"form-group\">
                                ";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 30, $this->source); })()), "nom", [], "any", false, false, false, 30), 'label', ["label" => "Nom"]);
        yield "
                                ";
        // line 31
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 31, $this->source); })()), "nom", [], "any", false, false, false, 31), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 32, $this->source); })()), "nom", [], "any", false, false, false, 32), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 35
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 35, $this->source); })()), "prenom", [], "any", false, false, false, 35), 'label', ["label" => "Prénom"]);
        yield "
                                ";
        // line 36
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 36, $this->source); })()), "prenom", [], "any", false, false, false, 36), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 37
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 37, $this->source); })()), "prenom", [], "any", false, false, false, 37), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 40, $this->source); })()), "email", [], "any", false, false, false, 40), 'label', ["label" => "Email"]);
        yield "
                                ";
        // line 41
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 41, $this->source); })()), "email", [], "any", false, false, false, 41), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 42
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 42, $this->source); })()), "email", [], "any", false, false, false, 42), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 45
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 45, $this->source); })()), "type", [], "any", false, false, false, 45), 'label', ["label" => "Type"]);
        yield "
                                ";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 46, $this->source); })()), "type", [], "any", false, false, false, 46), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 47
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 47, $this->source); })()), "type", [], "any", false, false, false, 47), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 50
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 50, $this->source); })()), "age", [], "any", false, false, false, 50), 'label', ["label" => "Age"]);
        yield "
                                ";
        // line 51
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 51, $this->source); })()), "age", [], "any", false, false, false, 51), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 52
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 52, $this->source); })()), "age", [], "any", false, false, false, 52), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 55
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 55, $this->source); })()), "numerotelephone", [], "any", false, false, false, 55), 'label', ["label" => "Numero de telephone"]);
        yield "
                                ";
        // line 56
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 56, $this->source); })()), "numerotelephone", [], "any", false, false, false, 56), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 57
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 57, $this->source); })()), "numerotelephone", [], "any", false, false, false, 57), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 60
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 60, $this->source); })()), "plainPassword", [], "any", false, false, false, 60), 'label', ["label" => "Mot de passe"]);
        yield "
                                ";
        // line 61
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 61, $this->source); })()), "plainPassword", [], "any", false, false, false, 61), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 62
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 62, $this->source); })()), "plainPassword", [], "any", false, false, false, 62), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                           
                                ";
        // line 66
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 66, $this->source); })()), "agreeTerms", [], "any", false, false, false, 66), 'widget', ["label" => "J'accepte les conditions d'utilisation"]);
        yield "
                                 ";
        // line 67
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 67, $this->source); })()), "agreeTerms", [], "any", false, false, false, 67), 'label', ["label" => "J'accepte les conditions d'utilisation"]);
        yield "
                                ";
        // line 68
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 68, $this->source); })()), "agreeTerms", [], "any", false, false, false, 68), 'errors');
        yield "
                            </div>
                            <button type=\"submit\" class=\"btn btn-main btn-round-full\">S'inscrire</button>
                        ";
        // line 71
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 71, $this->source); })()), 'form_end');
        yield "
                        <p class=\"mt-3\">Vous avez déjà un compte? <a href=\"";
        // line 72
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\">Se connecter ici</a></p>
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
        // line 84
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

    // line 184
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

        // line 185
        yield "    

        <script src=\"";
        // line 187
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery-3.3.1.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 188
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/popper.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 189
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 190
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/owl.carousel.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 191
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.magnific-popup.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 192
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.easing.1.3.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 193
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/isotope.pkgd.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 194
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/slicknav.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 195
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.nicescroll.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 196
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
        return "registration/register.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  428 => 196,  424 => 195,  420 => 194,  416 => 193,  412 => 192,  408 => 191,  404 => 190,  400 => 189,  396 => 188,  392 => 187,  388 => 185,  375 => 184,  264 => 84,  249 => 72,  245 => 71,  239 => 68,  235 => 67,  231 => 66,  224 => 62,  220 => 61,  216 => 60,  210 => 57,  206 => 56,  202 => 55,  196 => 52,  192 => 51,  188 => 50,  182 => 47,  178 => 46,  174 => 45,  168 => 42,  164 => 41,  160 => 40,  154 => 37,  150 => 36,  146 => 35,  140 => 32,  136 => 31,  132 => 30,  127 => 28,  123 => 27,  113 => 20,  103 => 13,  98 => 11,  94 => 10,  90 => 9,  86 => 8,  82 => 7,  76 => 3,  63 => 2,  52 => 184,  50 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/registration/register.html.twig #}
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
       <div class=\"container\">
    <div class=\"row\">
        <div class=\"col-12 text-left\">
            <img src=\"{{ asset('Front/images/innova.png') }}\" alt=\"InnovaHealth Logo\" class=\"img-fluid mb-4\" style=\"max-width: 400px;\">
        </div>
    </div>
    <div class=\"row justify-content-center\">
                <div class=\"col-lg-6 col-md-10\">
                    <div class=\"appoinment-wrap mt-5 mt-lg-0\">
                        <h2 class=\"mb-2 title-color\">S'inscrire</h2>
                        {{ form_start(registrationForm,{'attr':{'novalidate':'novalidate'}}, {'attr': {'class': 'registration-form'}}) }}
                            {{ form_errors(registrationForm) }}
                            <div class=\"form-group\">
                                {{ form_label(registrationForm.nom, 'Nom') }}
                                {{ form_widget(registrationForm.nom, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.nom) }}
                            </div>
                            <div class=\"form-group\">
                                {{ form_label(registrationForm.prenom, 'Prénom') }}
                                {{ form_widget(registrationForm.prenom, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.prenom) }}
                            </div>
                            <div class=\"form-group\">
                                {{ form_label(registrationForm.email, 'Email') }}
                                {{ form_widget(registrationForm.email, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.email) }}
                            </div>
                            <div class=\"form-group\">
                                {{ form_label(registrationForm.type, 'Type') }}
                                {{ form_widget(registrationForm.type, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.type) }}
                            </div>
                            <div class=\"form-group\">
                                {{ form_label(registrationForm.age, 'Age') }}
                                {{ form_widget(registrationForm.age, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.age) }}
                            </div>
                            <div class=\"form-group\">
                                {{ form_label(registrationForm.numerotelephone, 'Numero de telephone') }}
                                {{ form_widget(registrationForm.numerotelephone, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.numerotelephone) }}
                            </div>
                            <div class=\"form-group\">
                                {{ form_label(registrationForm.plainPassword, 'Mot de passe') }}
                                {{ form_widget(registrationForm.plainPassword, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.plainPassword) }}
                            </div>
                            <div class=\"form-group\">
                           
                                {{ form_widget(registrationForm.agreeTerms, {'label': 'J\\'accepte les conditions d\\'utilisation'}) }}
                                 {{ form_label(registrationForm.agreeTerms, 'J\\'accepte les conditions d\\'utilisation') }}
                                {{ form_errors(registrationForm.agreeTerms) }}
                            </div>
                            <button type=\"submit\" class=\"btn btn-main btn-round-full\">S'inscrire</button>
                        {{ form_end(registrationForm) }}
                        <p class=\"mt-3\">Vous avez déjà un compte? <a href=\"{{ path('app_login') }}\">Se connecter ici</a></p>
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
    
{% endblock %}", "registration/register.html.twig", "C:\\Users\\bilel\\Downloads\\InnovaHealth-newbranch\\InnovaHealth-newbranch\\templates\\registration\\register.html.twig");
    }
}
