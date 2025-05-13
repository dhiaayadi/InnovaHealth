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

/* dossierMedicale/pdf.html.twig */
class __TwigTemplate_4b18dee98aa0eaf272a6b3085e03c3ed extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dossierMedicale/pdf.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dossierMedicale/pdf.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Dossier Médical</title>
     <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            max-width: 650px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            width: 120px;
            margin-bottom: 15px;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .info {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .icon {
            color: #007bff;
            margin-right: 12px;
            font-size: 20px;
            width: 30px;
        }

        p {
            font-size: 16px;
            color: #555;
            margin: 0;
            text-align: left;
            flex-grow: 1;
        }

        strong {
            color: #222;
        }
    </style>
</head>
<body>

    <div class=\"container\">
        <!-- Zone pour le logo -->
<img src=\"";
        // line 79
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\HttpFoundationExtension']->generateAbsoluteUrl($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("logogo.jpg")), "html", null, true);
        yield "\" alt=\"Logo de l'hôpital\" width=\"1000px\" height=\"200px\" class=\"logo\">

        <h1><i class=\"fas fa-notes-medical\"></i> Dossier Médical</h1>

        <div class=\"info\"><i class=\"fas fa-tint icon\"></i> <p><strong>Groupe Sanguin:</strong> ";
        // line 83
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 83, $this->source); })()), "groupeSanguin", [], "any", false, false, false, 83), "html", null, true);
        yield "</p></div>
        <div class=\"info\"><i class=\"fas fa-calendar-alt icon\"></i> <p><strong>Date de Création:</strong> ";
        // line 84
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 84, $this->source); })()), "datecreation", [], "any", false, false, false, 84), "d-m-Y"), "html", null, true);
        yield "</p></div>
        <div class=\"info\"><i class=\"fas fa-allergies icon\"></i> <p><strong>Allergies:</strong> ";
        // line 85
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["dossierMedicale"] ?? null), "allergies", [], "any", true, true, false, 85) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 85, $this->source); })()), "allergies", [], "any", false, false, false, 85)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 85, $this->source); })()), "allergies", [], "any", false, false, false, 85), "html", null, true)) : ("Non renseigné"));
        yield "</p></div>
        <div class=\"info\"><i class=\"fas fa-history icon\"></i> <p><strong>Antécédents Médicaux:</strong> ";
        // line 86
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["dossierMedicale"] ?? null), "antecedentsMedecaux", [], "any", true, true, false, 86) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 86, $this->source); })()), "antecedentsMedecaux", [], "any", false, false, false, 86)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 86, $this->source); })()), "antecedentsMedecaux", [], "any", false, false, false, 86), "html", null, true)) : ("Non renseigné"));
        yield "</p></div>
        <div class=\"info\"><i class=\"fas fa-pills icon\"></i> <p><strong>Traitements Actuels:</strong> ";
        // line 87
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["dossierMedicale"] ?? null), "traitementsActuels", [], "any", true, true, false, 87) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 87, $this->source); })()), "traitementsActuels", [], "any", false, false, false, 87)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 87, $this->source); })()), "traitementsActuels", [], "any", false, false, false, 87), "html", null, true)) : ("Non renseigné"));
        yield "</p></div>
    </div>

</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "dossierMedicale/pdf.html.twig";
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
        return array (  151 => 87,  147 => 86,  143 => 85,  139 => 84,  135 => 83,  128 => 79,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Dossier Médical</title>
     <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            max-width: 650px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            width: 120px;
            margin-bottom: 15px;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .info {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .icon {
            color: #007bff;
            margin-right: 12px;
            font-size: 20px;
            width: 30px;
        }

        p {
            font-size: 16px;
            color: #555;
            margin: 0;
            text-align: left;
            flex-grow: 1;
        }

        strong {
            color: #222;
        }
    </style>
</head>
<body>

    <div class=\"container\">
        <!-- Zone pour le logo -->
<img src=\"{{ absolute_url(asset('logogo.jpg')) }}\" alt=\"Logo de l'hôpital\" width=\"1000px\" height=\"200px\" class=\"logo\">

        <h1><i class=\"fas fa-notes-medical\"></i> Dossier Médical</h1>

        <div class=\"info\"><i class=\"fas fa-tint icon\"></i> <p><strong>Groupe Sanguin:</strong> {{ dossierMedicale.groupeSanguin }}</p></div>
        <div class=\"info\"><i class=\"fas fa-calendar-alt icon\"></i> <p><strong>Date de Création:</strong> {{ dossierMedicale.datecreation|date('d-m-Y') }}</p></div>
        <div class=\"info\"><i class=\"fas fa-allergies icon\"></i> <p><strong>Allergies:</strong> {{ dossierMedicale.allergies ?? 'Non renseigné' }}</p></div>
        <div class=\"info\"><i class=\"fas fa-history icon\"></i> <p><strong>Antécédents Médicaux:</strong> {{ dossierMedicale.antecedentsMedecaux ?? 'Non renseigné' }}</p></div>
        <div class=\"info\"><i class=\"fas fa-pills icon\"></i> <p><strong>Traitements Actuels:</strong> {{ dossierMedicale.traitementsActuels ?? 'Non renseigné' }}</p></div>
    </div>

</body>
</html>
", "dossierMedicale/pdf.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\dossierMedicale\\pdf.html.twig");
    }
}
