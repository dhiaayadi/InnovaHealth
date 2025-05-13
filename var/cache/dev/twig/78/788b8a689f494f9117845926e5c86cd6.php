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

/* founder/founder_credentials_email.html.twig */
class __TwigTemplate_3b26ef1bfc8c89dc26d9f96360cba733 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "founder/founder_credentials_email.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "founder/founder_credentials_email.html.twig"));

        // line 2
        yield "<!DOCTYPE html>
<html>
<head>
    <title>Identifiants pour l'accès à la back office</title>
</head>
<body>
    <p>Bonjour,</p>
    <p>Vos identifiants pour accéder à la back office sont les suivants :</p>
    <ul>
        <li>Email : ";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["username"]) || array_key_exists("username", $context) ? $context["username"] : (function () { throw new RuntimeError('Variable "username" does not exist.', 11, $this->source); })()), "html", null, true);
        yield "</li>
        <li>Mot de passe : ";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["password"]) || array_key_exists("password", $context) ? $context["password"] : (function () { throw new RuntimeError('Variable "password" does not exist.', 12, $this->source); })()), "html", null, true);
        yield "</li>
    </ul>
    <p>Cliquez sur le lien suivant pour réinitialiser votre mot de passe : <a href=\"";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["resetUrl"]) || array_key_exists("resetUrl", $context) ? $context["resetUrl"] : (function () { throw new RuntimeError('Variable "resetUrl" does not exist.', 14, $this->source); })()), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["resetUrl"]) || array_key_exists("resetUrl", $context) ? $context["resetUrl"] : (function () { throw new RuntimeError('Variable "resetUrl" does not exist.', 14, $this->source); })()), "html", null, true);
        yield "</a></p>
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
        return "founder/founder_credentials_email.html.twig";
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
        return array (  68 => 14,  63 => 12,  59 => 11,  48 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/founder/founder_credentials_email.html.twig #}
<!DOCTYPE html>
<html>
<head>
    <title>Identifiants pour l'accès à la back office</title>
</head>
<body>
    <p>Bonjour,</p>
    <p>Vos identifiants pour accéder à la back office sont les suivants :</p>
    <ul>
        <li>Email : {{ username }}</li>
        <li>Mot de passe : {{ password }}</li>
    </ul>
    <p>Cliquez sur le lien suivant pour réinitialiser votre mot de passe : <a href=\"{{ resetUrl }}\">{{ resetUrl }}</a></p>
</body>
</html>", "founder/founder_credentials_email.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\founder\\founder_credentials_email.html.twig");
    }
}
