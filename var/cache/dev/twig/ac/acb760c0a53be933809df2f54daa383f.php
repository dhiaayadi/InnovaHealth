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

/* profile/edit.html.twig */
class __TwigTemplate_8b16f5ff85fc323c2a40d553b6b68fbd extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "profile/edit.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "profile/edit.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "profile/edit.html.twig", 2);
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

        yield "Profile";
        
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
        <div class=\"container\">
            <div class=\"row align-items-center\">
                <div class=\"col-lg-3\">
                    <img src=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/logo.png"), "html", null, true);
        yield "\" alt=\"Logo\" class=\"img-fluid\">
                </div>
                <div class=\"col-lg-6 col-md-10\">
                    <div class=\"appoinment-wrap mt-5 mt-lg-0\">
                        <h2 class=\"mb-2 title-color\">Profile</h2>
                        ";
        // line 27
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "session", [], "any", false, true, false, 27), "flashbag", [], "any", false, true, false, 27), "get", ["success"], "method", true, true, false, 27)) {
            // line 28
            yield "        <div class=\"alert alert-success\">
            ";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 29, $this->source); })()), "session", [], "any", false, false, false, 29), "flashbag", [], "any", false, false, false, 29), "get", ["success"], "method", false, false, false, 29)), "html", null, true);
            yield "
        </div>
    ";
        }
        // line 32
        yield "                        ";
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 32, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "
                            ";
        // line 33
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 33, $this->source); })()), 'errors');
        yield "
                            <div class=\"form-group\">
                                ";
        // line 35
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 35, $this->source); })()), "nom", [], "any", false, false, false, 35), 'label', ["label" => "Nom"]);
        yield "
                                ";
        // line 36
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 36, $this->source); })()), "nom", [], "any", false, false, false, 36), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 37
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 37, $this->source); })()), "nom", [], "any", false, false, false, 37), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 40, $this->source); })()), "prenom", [], "any", false, false, false, 40), 'label', ["label" => "Prénom"]);
        yield "
                                ";
        // line 41
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 41, $this->source); })()), "prenom", [], "any", false, false, false, 41), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 42
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 42, $this->source); })()), "prenom", [], "any", false, false, false, 42), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 45
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 45, $this->source); })()), "age", [], "any", false, false, false, 45), 'label', ["label" => "Age"]);
        yield "
                                ";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 46, $this->source); })()), "age", [], "any", false, false, false, 46), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 47
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 47, $this->source); })()), "age", [], "any", false, false, false, 47), 'errors');
        yield "
                            </div>
                            <div class=\"form-group\">
                                ";
        // line 50
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 50, $this->source); })()), "numerotelephone", [], "any", false, false, false, 50), 'label', ["label" => "Numero de telephone"]);
        yield "
                                ";
        // line 51
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 51, $this->source); })()), "numerotelephone", [], "any", false, false, false, 51), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                                ";
        // line 52
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 52, $this->source); })()), "numerotelephone", [], "any", false, false, false, 52), 'errors');
        yield "
                            </div>
                            <button type=\"submit\" class=\"btn btn-main btn-round-full\">Mettre A Jour Profile</button>
                        ";
        // line 55
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 55, $this->source); })()), 'form_end');
        yield "
                        <p class=\"mt-3\"><a href=\"";
        // line 56
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_index");
        yield "\">Cliquer ici pour retouner a la page d'acceuil </a></p>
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
        // line 69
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

    // line 169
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

        // line 170
        yield "    <script>
document.addEventListener('DOMContentLoaded', (event) => {
    const nomInput = document.getElementById('registration_form_nom');
    const prenomInput = document.getElementById('registration_form_prenom');
    const emailInput = document.getElementById('registration_form_email');
    const ageInput = document.getElementById('registration_form_age');
    const numerotelephoneInput = document.getElementById('registration_form_numerotelephone');
    const passwordInput = document.getElementById('registration-form_plainPassword');
    const agreeTermsInput = document.getElementById('registration_form_agreeTerms');

    nomInput.addEventListener('input', validateNom);
    prenomInput.addEventListener('input', validatePrenom);
    emailInput.addEventListener('input', validateEmail);
    ageInput.addEventListener('input', validateAge);
    numerotelephoneInput.addEventListener('input', validateNumerotelephone);
    passwordInput.addEventListener('input', validatePassword);
    agreeTermsInput.addEventListener('change', validateAgreeTerms);
});

function validateNom() {
    const nomInput = document.getElementById('registration_form_nom');
    const nomValue = nomInput.value.trim();
    if (nomValue === '') {
        nomInput.setCustomValidity('Le nom est requis.');
    } else {
        nomInput.setCustomValidity('');
    }
}

function validatePrenom() {
    const prenomInput = document.getElementById('registration_form_prenom');
    const prenomValue = prenomInput.value.trim();
    if (prenomValue === '') {
        prenomInput.setCustomValidity('Le prénom est requis.');
    } else {
        prenomInput.setCustomValidity('');
    }
}

function validateEmail() {
    const emailInput = document.getElementById('registration_form_email');
    const emailValue = emailInput.value.trim();
    const emailPattern = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+\$/;
    if (!emailPattern.test(emailValue)) {
        emailInput.setCustomValidity('Veuillez entrer une adresse email valide.');
    } else {
        emailInput.setCustomValidity('');
    }
}

function validateAge() {
    const ageInput = document.getElementById('registration_form_age');
    const ageValue = ageInput.value.trim();
    if (ageValue === '' || isNaN(ageValue) || ageValue <= 0) {
        ageInput.setCustomValidity('L\\'âge doit être un nombre positif.');
    } else {
        ageInput.setCustomValidity('');
    }
}

function validateNumerotelephone() {
    const numerotelephoneInput = document.getElementById('registration_form_numerotelephone');
    const numerotelephoneNumber = numerotelephoneInput.value.trim();
    const phonePattern = /^\\d{10}\$/; // Exemple pour un numéro de téléphone de 10 chiffres
    if (!phonePattern.test(numerotelephoneNumber)) {
        numerotelephoneInput.setCustomValidity('Veuillez entrer un numéro de téléphone valide.');
    } else {
        numerotelephoneInput.setCustomValidity('');
    }
}

function validatePassword() {
    const passwordInput = document.getElementById('registration_form_plainPassword');
    const passwordValue = passwordInput.value.trim();
    if (passwordValue.length < 8) {
        passwordInput.setCustomValidity('Le mot de passe doit contenir au moins 8 caractères.');
    } else {
        passwordInput.setCustomValidity('');
    }
}

function validateAgreeTerms() {
    const agreeTermsInput = document.getElementById('registration_form_agreeTerms');
    if (!agreeTermsInput.checked) {
        agreeTermsInput.setCustomValidity('Vous devez accepter les conditions d\\'utilisation.');
    } else {
        agreeTermsInput.setCustomValidity('');
    }
}
</script>

        <script src=\"";
        // line 261
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery-3.3.1.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 262
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/popper.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 263
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 264
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/owl.carousel.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 265
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.magnific-popup.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 266
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.easing.1.3.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 267
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/isotope.pkgd.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 268
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/slicknav.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 269
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.nicescroll.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 270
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
        return "profile/edit.html.twig";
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
        return array (  496 => 270,  492 => 269,  488 => 268,  484 => 267,  480 => 266,  476 => 265,  472 => 264,  468 => 263,  464 => 262,  460 => 261,  367 => 170,  354 => 169,  243 => 69,  227 => 56,  223 => 55,  217 => 52,  213 => 51,  209 => 50,  203 => 47,  199 => 46,  195 => 45,  189 => 42,  185 => 41,  181 => 40,  175 => 37,  171 => 36,  167 => 35,  162 => 33,  157 => 32,  151 => 29,  148 => 28,  146 => 27,  138 => 22,  128 => 15,  123 => 13,  119 => 12,  115 => 11,  111 => 10,  107 => 9,  101 => 5,  88 => 4,  65 => 3,  42 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/registration/register.html.twig #}
{% extends 'base.html.twig' %}
{% block title %}Profile{% endblock %}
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
            <div class=\"row align-items-center\">
                <div class=\"col-lg-3\">
                    <img src=\"{{ asset('Front/images/logo.png') }}\" alt=\"Logo\" class=\"img-fluid\">
                </div>
                <div class=\"col-lg-6 col-md-10\">
                    <div class=\"appoinment-wrap mt-5 mt-lg-0\">
                        <h2 class=\"mb-2 title-color\">Profile</h2>
                        {% if app.session.flashbag.get('success') is defined %}
        <div class=\"alert alert-success\">
            {{ app.session.flashbag.get('success')|first }}
        </div>
    {% endif %}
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
                                {{ form_label(registrationForm.age, 'Age') }}
                                {{ form_widget(registrationForm.age, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.age) }}
                            </div>
                            <div class=\"form-group\">
                                {{ form_label(registrationForm.numerotelephone, 'Numero de telephone') }}
                                {{ form_widget(registrationForm.numerotelephone, {'attr': {'class': 'form-control'}}) }}
                                {{ form_errors(registrationForm.numerotelephone) }}
                            </div>
                            <button type=\"submit\" class=\"btn btn-main btn-round-full\">Mettre A Jour Profile</button>
                        {{ form_end(registrationForm) }}
                        <p class=\"mt-3\"><a href=\"{{ path('app_index') }}\">Cliquer ici pour retouner a la page d'acceuil </a></p>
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
    <script>
document.addEventListener('DOMContentLoaded', (event) => {
    const nomInput = document.getElementById('registration_form_nom');
    const prenomInput = document.getElementById('registration_form_prenom');
    const emailInput = document.getElementById('registration_form_email');
    const ageInput = document.getElementById('registration_form_age');
    const numerotelephoneInput = document.getElementById('registration_form_numerotelephone');
    const passwordInput = document.getElementById('registration-form_plainPassword');
    const agreeTermsInput = document.getElementById('registration_form_agreeTerms');

    nomInput.addEventListener('input', validateNom);
    prenomInput.addEventListener('input', validatePrenom);
    emailInput.addEventListener('input', validateEmail);
    ageInput.addEventListener('input', validateAge);
    numerotelephoneInput.addEventListener('input', validateNumerotelephone);
    passwordInput.addEventListener('input', validatePassword);
    agreeTermsInput.addEventListener('change', validateAgreeTerms);
});

function validateNom() {
    const nomInput = document.getElementById('registration_form_nom');
    const nomValue = nomInput.value.trim();
    if (nomValue === '') {
        nomInput.setCustomValidity('Le nom est requis.');
    } else {
        nomInput.setCustomValidity('');
    }
}

function validatePrenom() {
    const prenomInput = document.getElementById('registration_form_prenom');
    const prenomValue = prenomInput.value.trim();
    if (prenomValue === '') {
        prenomInput.setCustomValidity('Le prénom est requis.');
    } else {
        prenomInput.setCustomValidity('');
    }
}

function validateEmail() {
    const emailInput = document.getElementById('registration_form_email');
    const emailValue = emailInput.value.trim();
    const emailPattern = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+\$/;
    if (!emailPattern.test(emailValue)) {
        emailInput.setCustomValidity('Veuillez entrer une adresse email valide.');
    } else {
        emailInput.setCustomValidity('');
    }
}

function validateAge() {
    const ageInput = document.getElementById('registration_form_age');
    const ageValue = ageInput.value.trim();
    if (ageValue === '' || isNaN(ageValue) || ageValue <= 0) {
        ageInput.setCustomValidity('L\\'âge doit être un nombre positif.');
    } else {
        ageInput.setCustomValidity('');
    }
}

function validateNumerotelephone() {
    const numerotelephoneInput = document.getElementById('registration_form_numerotelephone');
    const numerotelephoneNumber = numerotelephoneInput.value.trim();
    const phonePattern = /^\\d{10}\$/; // Exemple pour un numéro de téléphone de 10 chiffres
    if (!phonePattern.test(numerotelephoneNumber)) {
        numerotelephoneInput.setCustomValidity('Veuillez entrer un numéro de téléphone valide.');
    } else {
        numerotelephoneInput.setCustomValidity('');
    }
}

function validatePassword() {
    const passwordInput = document.getElementById('registration_form_plainPassword');
    const passwordValue = passwordInput.value.trim();
    if (passwordValue.length < 8) {
        passwordInput.setCustomValidity('Le mot de passe doit contenir au moins 8 caractères.');
    } else {
        passwordInput.setCustomValidity('');
    }
}

function validateAgreeTerms() {
    const agreeTermsInput = document.getElementById('registration_form_agreeTerms');
    if (!agreeTermsInput.checked) {
        agreeTermsInput.setCustomValidity('Vous devez accepter les conditions d\\'utilisation.');
    } else {
        agreeTermsInput.setCustomValidity('');
    }
}
</script>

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
    
{% endblock %}", "profile/edit.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\profile\\edit.html.twig");
    }
}
