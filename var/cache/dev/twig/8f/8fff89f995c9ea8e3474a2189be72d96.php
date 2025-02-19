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

/* formation/modifierFormation.html.twig */
class __TwigTemplate_4da58c2d434475604eee122a589db25d extends Template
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
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/modifierFormation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/modifierFormation.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "formation/modifierFormation.html.twig", 1);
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

        yield "Modifier Formation";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "    <h1>Modifier la Formation</h1>

    ";
        // line 8
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 8, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "

    <!-- Titre -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 12
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 12, $this->source); })()), "Titre", [], "any", false, false, false, 12), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 14
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 14, $this->source); })()), "Titre", [], "any", false, false, false, 14), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Titre de la formation"]]);
        yield "
            ";
        // line 15
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 15, $this->source); })()), "Titre", [], "any", false, false, false, 15), 'errors'))) {
            // line 16
            yield "                                                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 16, $this->source); })()), "Titre", [], "any", false, false, false, 16), 'errors');
            yield "</small>
                                            ";
        }
        // line 18
        yield "        </div>
    </div>

    <!-- Description -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 23
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 23, $this->source); })()), "Description", [], "any", false, false, false, 23), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 25, $this->source); })()), "Description", [], "any", false, false, false, 25), 'widget', ["attr" => ["class" => "form-control", "rows" => 3, "placeholder" => "Description de la formation"]]);
        yield "
            ";
        // line 26
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 26, $this->source); })()), "Description", [], "any", false, false, false, 26), 'errors'))) {
            // line 27
            yield "                                                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 27, $this->source); })()), "Description", [], "any", false, false, false, 27), 'errors');
            yield "</small>
                                            ";
        }
        // line 29
        yield "        </div>
    </div>

    <!-- Date Début et Fin -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 34
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), "dateDebut", [], "any", false, false, false, 34), 'label');
        yield "</label>
        <div class=\"col-sm-3\">
            ";
        // line 36
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 36, $this->source); })()), "dateDebut", [], "any", false, false, false, 36), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 37
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 37, $this->source); })()), "dateDebut", [], "any", false, false, false, 37), 'errors'))) {
            // line 38
            yield "            <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 38, $this->source); })()), "dateDebut", [], "any", false, false, false, 38), 'errors');
            yield "</small>
        ";
        }
        // line 40
        yield "        </div>
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 41
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 41, $this->source); })()), "dateFin", [], "any", false, false, false, 41), 'label');
        yield "</label>
        <div class=\"col-sm-3\">
            ";
        // line 43
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 43, $this->source); })()), "dateFin", [], "any", false, false, false, 43), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
             ";
        // line 44
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 44, $this->source); })()), "dateFin", [], "any", false, false, false, 44), 'errors'))) {
            // line 45
            yield "            <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 45, $this->source); })()), "dateFin", [], "any", false, false, false, 45), 'errors');
            yield "</small>
        ";
        }
        // line 47
        yield "        </div>
    </div>

    <!-- Lieu -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 52
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 52, $this->source); })()), "lieu", [], "any", false, false, false, 52), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 54
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 54, $this->source); })()), "lieu", [], "any", false, false, false, 54), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Lieu de la formation"]]);
        yield "
             ";
        // line 55
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 55, $this->source); })()), "lieu", [], "any", false, false, false, 55), 'errors'))) {
            // line 56
            yield "                                                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 56, $this->source); })()), "lieu", [], "any", false, false, false, 56), 'errors');
            yield "</small>
                                            ";
        }
        // line 58
        yield "        </div>
    </div>

    <!-- Prix -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 63
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 63, $this->source); })()), "prix", [], "any", false, false, false, 63), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 65
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 65, $this->source); })()), "prix", [], "any", false, false, false, 65), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Prix de la formation"]]);
        yield "
            ";
        // line 66
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 66, $this->source); })()), "prix", [], "any", false, false, false, 66), 'errors'))) {
            // line 67
            yield "                                                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 67, $this->source); })()), "prix", [], "any", false, false, false, 67), 'errors');
            yield "</small>
                                            ";
        }
        // line 69
        yield "        </div>
    </div>

    <!-- Categorie -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 74
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 74, $this->source); })()), "categorie", [], "any", false, false, false, 74), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 76
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 76, $this->source); })()), "categorie", [], "any", false, false, false, 76), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Categorie"]]);
        yield "
             ";
        // line 77
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 77, $this->source); })()), "categorie", [], "any", false, false, false, 77), 'errors'))) {
            // line 78
            yield "            <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 78, $this->source); })()), "categorie", [], "any", false, false, false, 78), 'errors');
            yield "</small>
        ";
        }
        // line 80
        yield "        </div>
    </div>

    <!-- Image Actuelle et Nouvelle Image -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">Image actuelle</label>
        <div class=\"col-sm-9\">
            ";
        // line 87
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 87, $this->source); })()), "image", [], "any", false, false, false, 87)) {
            // line 88
            yield "                <img src=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 88, $this->source); })()), "image", [], "any", false, false, false, 88))), "html", null, true);
            yield "\" alt=\"Image de la formation\" style=\"width: 100px; height: auto;\">
            ";
        } else {
            // line 90
            yield "                <p>Aucune image téléchargée.</p>
            ";
        }
        // line 92
        yield "        </div>
    </div>

    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 96
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 96, $this->source); })()), "image", [], "any", false, false, false, 96), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 98
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 98, $this->source); })()), "image", [], "any", false, false, false, 98), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 99
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 99, $this->source); })()), "image", [], "any", false, false, false, 99), 'errors'))) {
            // line 100
            yield "                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 100, $this->source); })()), "image", [], "any", false, false, false, 100), 'errors');
            yield "</small>
            ";
        }
        // line 102
        yield "        </div>
    </div>

    <!-- Boutons -->
    <div class=\"form-group row\">
        <div class=\"col-sm-12 text-right\">
            <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
<button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 109
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste");
        yield "'\">Annuler</button>
 </div>
    </div>

    ";
        // line 113
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 113, $this->source); })()), 'form_end');
        yield "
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
        return "formation/modifierFormation.html.twig";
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
        return array (  328 => 113,  321 => 109,  312 => 102,  306 => 100,  304 => 99,  300 => 98,  295 => 96,  289 => 92,  285 => 90,  279 => 88,  277 => 87,  268 => 80,  262 => 78,  260 => 77,  256 => 76,  251 => 74,  244 => 69,  238 => 67,  236 => 66,  232 => 65,  227 => 63,  220 => 58,  214 => 56,  212 => 55,  208 => 54,  203 => 52,  196 => 47,  190 => 45,  188 => 44,  184 => 43,  179 => 41,  176 => 40,  170 => 38,  168 => 37,  164 => 36,  159 => 34,  152 => 29,  146 => 27,  144 => 26,  140 => 25,  135 => 23,  128 => 18,  122 => 16,  120 => 15,  116 => 14,  111 => 12,  104 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Modifier Formation{% endblock %}

{% block body %}
    <h1>Modifier la Formation</h1>

    {{ form_start(form, {'attr':{'novalidate':'novalidate'}}, {'attr': {'class': 'form-horizontal'}}) }}

    <!-- Titre -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Titre) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.Titre, {'attr': {'class': 'form-control', 'placeholder': 'Titre de la formation'}}) }}
            {% if form_errors(form.Titre) is not empty %}
                                                <small class=\"form-text text-muted\">{{ form_errors(form.Titre) }}</small>
                                            {% endif %}
        </div>
    </div>

    <!-- Description -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Description) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.Description, {'attr': {'class': 'form-control', 'rows': 3, 'placeholder': 'Description de la formation'}}) }}
            {% if form_errors(form.Description) is not empty %}
                                                <small class=\"form-text text-muted\">{{ form_errors(form.Description) }}</small>
                                            {% endif %}
        </div>
    </div>

    <!-- Date Début et Fin -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.dateDebut) }}</label>
        <div class=\"col-sm-3\">
            {{ form_widget(form.dateDebut, {'attr': {'class': 'form-control'}}) }}
            {% if form_errors(form.dateDebut) is not empty %}
            <small class=\"form-text text-danger\">{{ form_errors(form.dateDebut) }}</small>
        {% endif %}
        </div>
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.dateFin) }}</label>
        <div class=\"col-sm-3\">
            {{ form_widget(form.dateFin, {'attr': {'class': 'form-control'}}) }}
             {% if form_errors(form.dateFin) is not empty %}
            <small class=\"form-text text-danger\">{{ form_errors(form.dateFin) }}</small>
        {% endif %}
        </div>
    </div>

    <!-- Lieu -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.lieu) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.lieu, {'attr': {'class': 'form-control', 'placeholder': 'Lieu de la formation'}}) }}
             {% if form_errors(form.lieu) is not empty %}
                                                <small class=\"form-text text-muted\">{{ form_errors(form.lieu) }}</small>
                                            {% endif %}
        </div>
    </div>

    <!-- Prix -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.prix) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.prix, {'attr': {'class': 'form-control', 'placeholder': 'Prix de la formation'}}) }}
            {% if form_errors(form.prix) is not empty %}
                                                <small class=\"form-text text-muted\">{{ form_errors(form.prix) }}</small>
                                            {% endif %}
        </div>
    </div>

    <!-- Categorie -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.categorie) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.categorie, {'attr': {'class': 'form-control', 'placeholder': 'Categorie'}}) }}
             {% if form_errors(form.categorie) is not empty %}
            <small class=\"form-text text-muted\">{{ form_errors(form.categorie) }}</small>
        {% endif %}
        </div>
    </div>

    <!-- Image Actuelle et Nouvelle Image -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">Image actuelle</label>
        <div class=\"col-sm-9\">
            {% if formation.image %}
                <img src=\"{{ asset('uploads/' ~ formation.image) }}\" alt=\"Image de la formation\" style=\"width: 100px; height: auto;\">
            {% else %}
                <p>Aucune image téléchargée.</p>
            {% endif %}
        </div>
    </div>

    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.image) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.image, {'attr': {'class': 'form-control'}}) }}
            {% if form_errors(form.image) is not empty %}
                <small class=\"form-text text-muted\">{{ form_errors(form.image) }}</small>
            {% endif %}
        </div>
    </div>

    <!-- Boutons -->
    <div class=\"form-group row\">
        <div class=\"col-sm-12 text-right\">
            <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
<button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='{{ path('app_formation_liste') }}'\">Annuler</button>
 </div>
    </div>

    {{ form_end(form) }}
{% endblock %}
", "formation/modifierFormation.html.twig", "/Users/elatebourbi/Desktop/pidev/formation/templates/formation/modifierFormation.html.twig");
    }
}
