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

/* dossierMedicale/show.html.twig */
class __TwigTemplate_3d50f0916208a66f89733791b1134aba extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base1.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dossierMedicale/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dossierMedicale/show.html.twig"));

        $this->parent = $this->loadTemplate("base1.html.twig", "dossierMedicale/show.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<div class=\"content-page\">
    <div class=\"content\">
        <div class=\"container-fluid\">
            <div class=\"row\">
                <div class=\"col-12\">
                    <div class=\"card\">
                        <div class=\"card-body\">

                            <!-- Formulaire de recherche -->

                            <!-- Fin du formulaire de recherche -->

                            <!-- Tableau des dossierMedicale filtrées -->

                            <div class=\"row\">
                                <div class=\"col-8\">
                                    <div class=\"card mb-3\">
                                        <div class=\"card-body\">
                                            <h5 class=\"card-subtitle mb-2 text-muted\">GRP Sanguin:
                                                ";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 23, $this->source); })()), "groupeSanguin", [], "any", false, false, false, 23), "html", null, true);
        yield "</h5>
                                            <h7 class=\"card-subtitle mb-2 text-muted\">Créé le:
                                                ";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 25, $this->source); })()), "datecreation", [], "any", false, false, false, 25), "d-m-Y"), "html", null, true);
        yield "</h7>
                                            <img src=\"";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 26, $this->source); })()), "image", [], "any", false, false, false, 26))), "html", null, true);
        yield "\"
                                                style=\"width:80px; height:80px;\" />
                                            <div class=\"mt-3\">
                                                <p class=\"card-text\">
                                                    <strong>Allergies:</strong>
                                                    ";
        // line 31
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["dossierMedicale"] ?? null), "allergies", [], "any", true, true, false, 31) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 31, $this->source); })()), "allergies", [], "any", false, false, false, 31)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 31, $this->source); })()), "allergies", [], "any", false, false, false, 31), "html", null, true)) : ("Non renseigné"));
        yield "
                                                </p>
                                                <p class=\"card-text\">
                                                    <strong>Antécédents médicaux:</strong>
                                                    ";
        // line 35
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["dossierMedicale"] ?? null), "antecedentsMedecaux", [], "any", true, true, false, 35) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 35, $this->source); })()), "antecedentsMedecaux", [], "any", false, false, false, 35)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 35, $this->source); })()), "antecedentsMedecaux", [], "any", false, false, false, 35), "html", null, true)) : ("Non renseigné"));
        yield "
                                                </p>
                                                <p class=\"card-text\">
                                                    <strong>Traitements actuels:</strong>
                                                    ";
        // line 39
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["dossierMedicale"] ?? null), "traitementsActuels", [], "any", true, true, false, 39) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 39, $this->source); })()), "traitementsActuels", [], "any", false, false, false, 39)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 39, $this->source); })()), "traitementsActuels", [], "any", false, false, false, 39), "html", null, true)) : ("Non renseigné"));
        yield "
                                                </p>
                                                <p class=\"card-text\">
                                                    <strong>Notes:</strong>
                                                    ";
        // line 43
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["dossierMedicale"] ?? null), "notes", [], "any", true, true, false, 43) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 43, $this->source); })()), "notes", [], "any", false, false, false, 43)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 43, $this->source); })()), "notes", [], "any", false, false, false, 43), "html", null, true)) : ("Non renseigné"));
        yield "
                                                </p>
                                            </div>
                                            <!-- Formulaire d'envoi de message -->


                                            <div class=\"btn-group mt-3\" role=\"group\" aria-label=\"Actions\">
                                                <a href=\"";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("imprimer_dossier", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50)]), "html", null, true);
        yield "\"
                                                    class=\"btn btn-secondary\">Imrpimer</a>
                                                     <a href=\"";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("update_ab_dossier", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 52, $this->source); })()), "id", [], "any", false, false, false, 52)]), "html", null, true);
        yield "\"
                                                    class=\"btn btn-primary\">Modifier</a>
                                                <a href=\"";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_ab_dossier", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 54, $this->source); })()), "id", [], "any", false, false, false, 54)]), "html", null, true);
        yield "\"
                                                    class=\"btn btn-danger\"
                                                    onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce dossier médical ?');\">Supprimer</a>
                                            </div><br><br>
                                            <a href=\"";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_RapportMedicale", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 58, $this->source); })()), "id", [], "any", false, false, false, 58)]), "html", null, true);
        yield "\"
                                                class=\"btn btn-success\">Ajouter un rapport</a>
                                               
                                         </div>
                                    </div>
                                </div>
                                <div class=\"col-4\"> <div style=\"top: 0;\" class=\" text-center\">
                Scanner moi !! 
                <img src=\"";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["qr"]) || array_key_exists("qr", $context) ? $context["qr"] : (function () { throw new RuntimeError('Variable "qr" does not exist.', 66, $this->source); })()), "html", null, true);
        yield "\" width=\"100px\" height=\"100px\" alt=\"\">
                </div></div>

                            </div>
                            <!-- Fin du tableau des dossierMedicale filtrées -->
                            <hr>
                            <h1 class=\"text-center\">Listes des rapports medicale</h1>
                            <hr>


                            <div class=\"card\">
                                <div class=\"row\">
                                    ";
        // line 78
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dossierMedicale"]) || array_key_exists("dossierMedicale", $context) ? $context["dossierMedicale"] : (function () { throw new RuntimeError('Variable "dossierMedicale" does not exist.', 78, $this->source); })()), "rapportMedicales", [], "any", false, false, false, 78));
        foreach ($context['_seq'] as $context["_key"] => $context["response"]) {
            // line 79
            yield "                                    <div class=\"col-12\">
                                        <div class=\"card mb-3\">
                                            <div class=\"card-body\">
                                                <h6 class=\"card-subtitle mb-2 text-muted\">dossierMedicale:
                                                    ";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["response"], "dossierMedicale", [], "any", false, false, false, 83), "groupeSanguin", [], "any", false, false, false, 83), "html", null, true);
            yield "</h6>
                                                <h7 class=\"card-subtitle mb-2 text-muted\">Created:
                                                    ";
            // line 85
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "created", [], "any", false, false, false, 85), "d-m-Y"), "html", null, true);
            yield "</h7>
                                                <h5 class=\"card-title\">prescription:
                                                    ";
            // line 87
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "prescription", [], "any", false, false, false, 87), "html", null, true);
            yield "</h5>
                                                <div class=\"mt-3\">
                                                    <p class=\"card-text\">
                                                        <strong>Diagnostic:</strong>
                                                        ";
            // line 91
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["response"], "diagnostic", [], "any", true, true, false, 91) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["response"], "diagnostic", [], "any", false, false, false, 91)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "diagnostic", [], "any", false, false, false, 91), "html", null, true)) : ("Non renseigné"));
            yield "
                                                    </p>
                                                    <p class=\"card-text\">
                                                        <strong>Notes du médecin:</strong>
                                                        ";
            // line 95
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["response"], "notesMedcin", [], "any", true, true, false, 95) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["response"], "notesMedcin", [], "any", false, false, false, 95)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "notesMedcin", [], "any", false, false, false, 95), "html", null, true)) : ("Non renseigné"));
            yield "
                                                    </p>
                                                    <p class=\"card-text\">
                                                        <strong>Fichier joint:</strong>
                                                        ";
            // line 99
            if (CoreExtension::getAttribute($this->env, $this->source, $context["response"], "fichierJoint", [], "any", false, false, false, 99)) {
                // line 100
                yield "                                                        <!-- Lien de téléchargement du fichier joint -->
                                                        <a href=\"";
                // line 101
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, $context["response"], "fichierJoint", [], "any", false, false, false, 101))), "html", null, true);
                yield "\"
                                                            target=\"_blank\" class=\"btn btn-sm btn-outline-primary\">
                                                            <i class=\"fas fa-download\"></i>
                                                            Télécharger
                                                        </a>
                                                        ";
            } else {
                // line 107
                yield "                                                        <span class=\"text-muted\">Aucun fichier joint</span>
                                                        ";
            }
            // line 109
            yield "                                                    </p>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['response'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 117
        yield "
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        return "dossierMedicale/show.html.twig";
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
        return array (  260 => 117,  247 => 109,  243 => 107,  234 => 101,  231 => 100,  229 => 99,  222 => 95,  215 => 91,  208 => 87,  203 => 85,  198 => 83,  192 => 79,  188 => 78,  173 => 66,  162 => 58,  155 => 54,  150 => 52,  145 => 50,  135 => 43,  128 => 39,  121 => 35,  114 => 31,  106 => 26,  102 => 25,  97 => 23,  76 => 4,  63 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base1.html.twig' %}

{% block body%}
<div class=\"content-page\">
    <div class=\"content\">
        <div class=\"container-fluid\">
            <div class=\"row\">
                <div class=\"col-12\">
                    <div class=\"card\">
                        <div class=\"card-body\">

                            <!-- Formulaire de recherche -->

                            <!-- Fin du formulaire de recherche -->

                            <!-- Tableau des dossierMedicale filtrées -->

                            <div class=\"row\">
                                <div class=\"col-8\">
                                    <div class=\"card mb-3\">
                                        <div class=\"card-body\">
                                            <h5 class=\"card-subtitle mb-2 text-muted\">GRP Sanguin:
                                                {{ dossierMedicale.groupeSanguin }}</h5>
                                            <h7 class=\"card-subtitle mb-2 text-muted\">Créé le:
                                                {{ dossierMedicale.datecreation|date('d-m-Y') }}</h7>
                                            <img src=\"{{ asset('uploads/' ~ dossierMedicale.image) }}\"
                                                style=\"width:80px; height:80px;\" />
                                            <div class=\"mt-3\">
                                                <p class=\"card-text\">
                                                    <strong>Allergies:</strong>
                                                    {{ dossierMedicale.allergies ?? 'Non renseigné' }}
                                                </p>
                                                <p class=\"card-text\">
                                                    <strong>Antécédents médicaux:</strong>
                                                    {{ dossierMedicale.antecedentsMedecaux ?? 'Non renseigné' }}
                                                </p>
                                                <p class=\"card-text\">
                                                    <strong>Traitements actuels:</strong>
                                                    {{ dossierMedicale.traitementsActuels ?? 'Non renseigné' }}
                                                </p>
                                                <p class=\"card-text\">
                                                    <strong>Notes:</strong>
                                                    {{ dossierMedicale.notes ?? 'Non renseigné' }}
                                                </p>
                                            </div>
                                            <!-- Formulaire d'envoi de message -->


                                            <div class=\"btn-group mt-3\" role=\"group\" aria-label=\"Actions\">
                                                <a href=\"{{ path('imprimer_dossier', {'id': dossierMedicale.id}) }}\"
                                                    class=\"btn btn-secondary\">Imrpimer</a>
                                                     <a href=\"{{ path('update_ab_dossier', {'id': dossierMedicale.id}) }}\"
                                                    class=\"btn btn-primary\">Modifier</a>
                                                <a href=\"{{ path('delete_ab_dossier', {'id': dossierMedicale.id}) }}\"
                                                    class=\"btn btn-danger\"
                                                    onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce dossier médical ?');\">Supprimer</a>
                                            </div><br><br>
                                            <a href=\"{{ path ('add_RapportMedicale' , {'id':dossierMedicale.id}) }}\"
                                                class=\"btn btn-success\">Ajouter un rapport</a>
                                               
                                         </div>
                                    </div>
                                </div>
                                <div class=\"col-4\"> <div style=\"top: 0;\" class=\" text-center\">
                Scanner moi !! 
                <img src=\"{{qr}}\" width=\"100px\" height=\"100px\" alt=\"\">
                </div></div>

                            </div>
                            <!-- Fin du tableau des dossierMedicale filtrées -->
                            <hr>
                            <h1 class=\"text-center\">Listes des rapports medicale</h1>
                            <hr>


                            <div class=\"card\">
                                <div class=\"row\">
                                    {% for response in dossierMedicale.rapportMedicales %}
                                    <div class=\"col-12\">
                                        <div class=\"card mb-3\">
                                            <div class=\"card-body\">
                                                <h6 class=\"card-subtitle mb-2 text-muted\">dossierMedicale:
                                                    {{ response.dossierMedicale.groupeSanguin }}</h6>
                                                <h7 class=\"card-subtitle mb-2 text-muted\">Created:
                                                    {{ response.created|date('d-m-Y') }}</h7>
                                                <h5 class=\"card-title\">prescription:
                                                    {{ response.prescription }}</h5>
                                                <div class=\"mt-3\">
                                                    <p class=\"card-text\">
                                                        <strong>Diagnostic:</strong>
                                                        {{ response.diagnostic ?? 'Non renseigné' }}
                                                    </p>
                                                    <p class=\"card-text\">
                                                        <strong>Notes du médecin:</strong>
                                                        {{ response.notesMedcin ?? 'Non renseigné' }}
                                                    </p>
                                                    <p class=\"card-text\">
                                                        <strong>Fichier joint:</strong>
                                                        {% if response.fichierJoint %}
                                                        <!-- Lien de téléchargement du fichier joint -->
                                                        <a href=\"{{ asset('uploads/' ~ response.fichierJoint) }}\"
                                                            target=\"_blank\" class=\"btn btn-sm btn-outline-primary\">
                                                            <i class=\"fas fa-download\"></i>
                                                            Télécharger
                                                        </a>
                                                        {% else %}
                                                        <span class=\"text-muted\">Aucun fichier joint</span>
                                                        {% endif %}
                                                    </p>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                    {% endfor %}

                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}", "dossierMedicale/show.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\dossierMedicale\\show.html.twig");
    }
}
