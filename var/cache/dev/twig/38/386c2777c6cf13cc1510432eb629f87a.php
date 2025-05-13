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

/* services/index.html.twig */
class __TwigTemplate_81ac617bcef833767a732d75c5bba2fd extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "services/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "services/index.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
  <meta charset=\"utf-8\">
  <title>Innova Health</title>
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">
  <meta name=\"theme-name\" content=\"innovahealth\" />

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"front-office/images/favicon.png\" />

  <!-- CSS -->
  <link rel=\"stylesheet\" href=\"front-office/plugins/bootstrap/bootstrap.min.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/icofont/icofont.min.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/slick-carousel/slick/slick.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/slick-carousel/slick/slick-theme.css\">
  <link rel=\"stylesheet\" href=\"front-office/css/style.css\">
  <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css\">

  <style>
    .static-card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        margin-bottom: 20px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: #fff;
    }
    .static-card .card-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }
    .static-card .card-icon {
        font-size: 24px;
        color: #4169E1;
        margin-right: 10px;
    }
    .static-card .card-title {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        text-decoration: none;
    }
    .static-card .card-title:hover {
        color: #4169E1;
    }
    .static-card .card-description {
        font-size: 16px;
        color: #666;
    }
  </style>
</head>

<body id=\"top\">

<header>
  <div class=\"header-top-bar\">
    <div class=\"container\">
      <div class=\"row align-items-center\">
        <div class=\"col-lg-6\">
          <ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
            <li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>Aide@InnovaHealth.com</a></li>
            <li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA</li>
          </ul>
        </div>
        <div class=\"col-lg-6 text-lg-right top-right-bar mt-2 mt-lg-0\">
          <a href=\"tel:+23-345-67890\">
            <span>Call Now :</span>
            <span class=\"h4\">823-4565-13456</span>
          </a>
        </div>
      </div>
    </div>
  </div>

 <nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
\t\t<div class=\"container\">
\t\t\t<a class=\"navbar-brand\" href=\"";
        // line 82
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_index");
        yield "\">
\t\t\t\t <img src=\"";
        // line 83
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/innova.png"), "html", null, true);
        yield "\" alt=\"Logo\" class=\"img-fluid\">
\t\t\t</a>

\t\t\t<button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
\t\t\t\taria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
\t\t\t\t<span class=\"icofont-navigation-menu\"></span>
\t\t\t</button>

\t\t\t<div class=\"collapse navbar-collapse\" id=\"navbarmain\">
\t\t\t\t<ul class=\"navbar-nav ml-auto\">
\t\t\t\t\t<li class=\"nav-item active\"><a class=\"nav-link\" href=\"";
        // line 93
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_services");
        yield "\">Home</a></li>
\t\t\t\t\t<a class=\"nav-link\" href=\"";
        // line 94
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offres");
        yield "\">Offres</a>
\t\t\t\t\t

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"department.html\" id=\"dropdown02\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Rendez vous <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 101
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_rendezVous");
        yield "\">To make an appointment</a></li>
\t\t\t\t\t\t
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 103
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_rendezVous");
        yield "\">Requested appointments</a></li>

\t\t\t\t\t\t\t
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"Dossier Medicale.html\" id=\"dropdown03\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Dossier Medicale <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown03\">
            <li><a class=\"dropdown-item\" href=\"";
        // line 113
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_dossierMedicale");
        yield "\">Ajouter Dossier Médical</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 114
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_dossierMedicale");
        yield "\">Affichage des Dossiers Médicaux</a></li>
\t\t\t\t\t
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"Reclamation-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Reclamation <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 123
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_reclamation");
        yield "\">Réclamation</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 124
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reclamationFront");
        yield "\">Affichage réclamations</a></li>
                           <li><a class=\"dropdown-item\" href=\"";
        // line 125
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reponse");
        yield "\">Affichage des Réponses</a></li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Contact</a></li>
          <li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Compte <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 133
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile");
        yield "\">Profile</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 134
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\">Se Deconnecter</a></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
          
\t\t\t\t</ul>
        
\t\t\t</div>
\t\t</div>
\t</nav>
</header>

<!-- Slider Start -->
<section class=\"banner\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-lg-6 col-md-12 col-xl-7\">
        <div class=\"block\">
          <div class=\"divider mb-3\"></div>
          <span class=\"text-uppercase text-sm letter-spacing\">Total Health care solution</span>
          <h1 class=\"mb-3 mt-3\">Your most trusted health partner</h1>
          <p class=\"mb-4 pr-5\">A repudiandae ipsam labore ipsa voluptatum quidem quae laudantium quisquam aperiam maiores sunt fugit, deserunt rem suscipit placeat.</p>
          <div class=\"btn-container\">
            <a href=\"#\" target=\"_blank\" class=\"btn btn-main-2 btn-icon btn-round-full\">Make appoinment <i class=\"icofont-simple-right ml-2\"></i></a>
          </div>
          <!-- Gestion des services Section -->
          <div class=\"content-page mt-5\">
            <div class=\"content\">
              <div class=\"container-fluid\">
                <div class=\"row\">
                  <div class=\"col-12\">
                    <div class=\"card p-4\">
                      <h5 class=\"card-title mb-4\">Gestion des services</h5>
                      <div class=\"row\">
                        <div class=\"col-12 mb-4\">
                          <div class=\"static-card\">
                            <div class=\"card-header\">
                              <i class=\"fas fa-hospital card-icon\"></i>
                              <a href=\"#\" class=\"card-title\">Nom du Service 1</a>
                            </div>
                            <p class=\"card-description\">
                              Ce service coûte <strong>50 €</strong> et est disponible du <strong>01/01/2023</strong> au <strong>31/12/2023</strong>.
                            </p>
                          </div>
                        </div>
                        <div class=\"col-12 mb-4\">
                          <div class=\"static-card\">
                            <div class=\"card-header\">
                              <i class=\"fas fa-hospital card-icon\"></i>
                              <a href=\"#\" class=\"card-title\">Nom du Service 2</a>
                            </div>
                            <p class=\"card-description\">
                              Ce service coûte <strong>75 €</strong> et est disponible du <strong>15/03/2023</strong> au <strong>15/06/2023</strong>.
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"features\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-lg-12\">
        <div class=\"feature-block d-lg-flex\">
          <div class=\"feature-item mb-5 mb-lg-0\">
            <div class=\"feature-icon mb-4\">
              <i class=\"icofont-surgeon-alt\"></i>
            </div>
            <span>24 Hours Offres</span>
            <h4 class=\"mb-3\">Online Appoinment</h4>
            <p class=\"mb-4\">Get ALl time support for emergency. We have introduced the principle of family medicine.</p>
            <a href=\"#\" class=\"btn btn-main btn-round-full\">Make a appoinment</a>
          </div>
          <div class=\"feature-item mb-5 mb-lg-0\">
            <div class=\"feature-icon mb-4\">
              <i class=\"icofont-ui-clock\"></i>
            </div>
            <span>Timing schedule</span>
            <h4 class=\"mb-3\">Working Hours</h4>
            <ul class=\"w-hours list-unstyled\">
              <li class=\"d-flex justify-content-between\">Sun - Wed : <span>8:00 - 17:00</span></li>
              <li class=\"d-flex justify-content-between\">Thu - Fri : <span>9:00 - 17:00</span></li>
              <li class=\"d-flex justify-content-between\">Sat - Sun : <span>10:00 - 17:00</span></li>
            </ul>
          </div>
          <div class=\"feature-item mb-5 mb-lg-0\">
            <div class=\"feature-icon mb-4\">
              <i class=\"icofont-support\"></i>
            </div>
            <span>Emergency Cases</span>
            <h4 class=\"mb-3\">1-800-700-6200</h4>
            <p>Get ALl time support for emergency. We have introduced the principle of family medicine. Get Conneted with us for any urgency.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section about\">
  <div class=\"container\">
    <div class=\"row align-items-center\">
      <div class=\"col-lg-4 col-sm-6\">
        <div class=\"about-img\">
          <img src=\"front-office/images/about/img-1.jpg\" alt=\"\" class=\"img-fluid\">
          <img src=\"front-office/images/about/img-2.jpg\" alt=\"\" class=\"img-fluid mt-4\">
        </div>
      </div>
      <div class=\"col-lg-4 col-sm-6\">
        <div class=\"about-img mt-4 mt-lg-0\">
          <img src=\"front-office/images/about/img-3.jpg\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-4\">
        <div class=\"about-content pl-4 mt-4 mt-lg-0\">
          <h2 class=\"title-color\">Personal care <br>& healthy living</h2>
          <p class=\"mt-4 mb-5\">We provide best leading medicle Offres Nulla perferendis veniam deleniti ipsum officia dolores repellat laudantium obcaecati neque.</p>
          <a href=\"#\" class=\"btn btn-main-2 btn-round-full btn-icon\">Offres<i class=\"icofont-simple-right ml-3\"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"cta-section\">
  <div class=\"container\">
    <div class=\"cta position-relative\">
      <div class=\"row\">
        <div class=\"col-lg-3 col-md-6 col-sm-6\">
          <div class=\"counter-stat\">
            <i class=\"icofont-doctor\"></i>
            <span class=\"h3 counter\" data-count=\"58\">0</span>k
            <p>Happy People</p>
          </div>
        </div>
        <div class=\"col-lg-3 col-md-6 col-sm-6\">
          <div class=\"counter-stat\">
            <i class=\"icofont-flag\"></i>
            <span class=\"h3 counter\" data-count=\"700\">0</span>+
            <p>Surgery Comepleted</p>
          </div>
        </div>
        <div class=\"col-lg-3 col-md-6 col-sm-6\">
          <div class=\"counter-stat\">
            <i class=\"icofont-badge\"></i>
            <span class=\"h3 counter\" data-count=\"40\">0</span>+
            <p>Expert Dossier Medicale</p>
          </div>
        </div>
        <div class=\"col-lg-3 col-md-6 col-sm-6\">
          <div class=\"counter-stat\">
            <i class=\"icofont-globe\"></i>
            <span class=\"h3 counter\" data-count=\"20\">0</span>
            <p>Worldwide Branch</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section Offres gray-bg\">
  <div class=\"container\">
    <div class=\"row justify-content-center\">
      <div class=\"col-lg-7 text-center\">
        <div class=\"section-title\">
          <h2>Award winning patient care</h2>
          <div class=\"divider mx-auto my-4\"></div>
          <p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
        </div>
      </div>
    </div>
    <div class=\"row\">
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-laboratory text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Laboratory Offres</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-heart-beat-alt text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Heart Disease</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-tooth text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Dental Care</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-crutch text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Body Surgery</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-brain-alt text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Neurology Sargery</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-dna-alt-1 text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Gynecology</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section appoinment\">
  <div class=\"container\">
    <div class=\"row align-items-center\">
      <div class=\"col-lg-6\">
        <div class=\"appoinment-content\">
          <img src=\"front-office/images/about/img-3.jpg\" alt=\"\" class=\"img-fluid\">
          <div class=\"emergency\">
            <h2 class=\"text-lg\"><i class=\"icofont-phone-circle text-lg\"></i>+23 345 67980</h2>
          </div>
        </div>
      </div>
      <div class=\"col-lg-6 col-md-10\">
        <div class=\"appoinment-wrap mt-5 mt-lg-0\">
          <h2 class=\"mb-2 title-color\">Book appoinment</h2>
          <p class=\"mb-4\">Mollitia dicta commodi est recusandae iste, natus eum asperiores corrupti qui velit. Iste dolorum atque similique praesentium soluta.</p>
          <form id=\"#\" class=\"appoinment-form\" method=\"post\" action=\"#\">
            <div class=\"row\">
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <select class=\"form-control\" id=\"exampleFormControlSelect1\">
                    <option>Choose Department</option>
                    <option>Software Design</option>
                    <option>Development cycle</option>
                    <option>Software Development</option>
                    <option>Maintenance</option>
                    <option>Process Query</option>
                    <option>Cost and Duration</option>
                    <option>Modal Delivery</option>
                  </select>
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <select class=\"form-control\" id=\"exampleFormControlSelect2\">
                    <option>Select Dossier Medicale</option>
                    <option>Software Design</option>
                    <option>Development cycle</option>
                    <option>Software Development</option>
                    <option>Maintenance</option>
                    <option>Process Query</option>
                    <option>Cost and Duration</option>
                    <option>Modal Delivery</option>
                  </select>
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <input name=\"date\" id=\"date\" type=\"text\" class=\"form-control\" placeholder=\"dd/mm/yyyy\">
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <input name=\"time\" id=\"time\" type=\"text\" class=\"form-control\" placeholder=\"Time\">
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <input name=\"name\" id=\"name\" type=\"text\" class=\"form-control\" placeholder=\"Full Name\">
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <input name=\"phone\" id=\"phone\" type=\"number\" class=\"form-control\" placeholder=\"Phone Number\">
                </div>
              </div>
            </div>
            <div class=\"form-group-2 mb-4\">
              <textarea name=\"message\" id=\"message\" class=\"form-control\" rows=\"6\" placeholder=\"Your Message\"></textarea>
            </div>
            <a class=\"btn btn-main btn-round-full\" href=\"#\">Make Appoinment <i class=\"icofont-simple-right ml-2\"></i></a>
          </form>
        </div>
      </div>
    </div>
  </section>

<section class=\"section testimonial-2 gray-bg\">
  <div class=\"container\">
    <div class=\"row justify-content-center\">
      <div class=\"col-lg-7\">
        <div class=\"section-title text-center\">
          <h2>We served over 5000+ Patients</h2>
          <div class=\"divider mx-auto my-4\"></div>
          <p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
        </div>
      </div>
    </div>
    <div class=\"row align-items-center\">
      <div class=\"col-lg-12 testimonial-wrap-2\">
        <div class=\"testimonial-block style-2 gray-bg\">
          <i class=\"icofont-quote-right\"></i>
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb1.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Amazing Offres!</h4>
            <span>John Partho</span>
            <p>They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
        </div>
        <div class=\"testimonial-block style-2 gray-bg\">
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb2.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Expert Dossier Medicale!</h4>
            <span>Mullar Sarth</span>
            <p>They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
          <i class=\"icofont-quote-right\"></i>
        </div>
        <div class=\"testimonial-block style-2 gray-bg\">
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb3.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Good Support!</h4>
            <span>Kolis Mullar</span>
            <p>They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
          <i class=\"icofont-quote-right\"></i>
        </div>
        <div class=\"testimonial-block style-2 gray-bg\">
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb4.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Nice Environment!</h4>
            <span>Partho Sarothi</span>
            <p class=\"mt-4\">They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
          <i class=\"icofont-quote-right\"></i>
        </div>
        <div class=\"testimonial-block style-2 gray-bg\">
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb1.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Modern Offres!</h4>
            <span>Kolis Mullar</span>
            <p>They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
          <i class=\"icofont-quote-right\"></i>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section clients\">
  <div class=\"container\">
    <div class=\"row justify-content-center\">
      <div class=\"col-lg-7\">
        <div class=\"section-title text-center\">
          <h2>Partners who support us</h2>
          <div class=\"divider mx-auto my-4\"></div>
          <p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
        </div>
      </div>
    </div>
    <div class=\"row clients-logo\">
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/1.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/2.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/3.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/4.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/5.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/6.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/3.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/4.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/5.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/6.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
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
            Copyright © 2024, Designed & Developed by <a href=\"https://themefisher.com/\">Themefisher</a>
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

<!-- Scripts -->
<script src=\"front-office/plugins/jquery/jquery.js\"></script>
<script src=\"front-office/plugins/bootstrap/bootstrap.min.js\"></script>
<script src=\"front-office/plugins/slick-carousel/slick/slick.min.js\"></script>
<script src=\"front-office/plugins/shuffle/shuffle.min.js\"></script>
<script src=\"https://maps.googleapis.com/maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA\"></script>
<script src=\"front-office/plugins/google-map/gmap.js\"></script>
<script src=\"front-office/js/script.js\"></script>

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
        return "services/index.html.twig";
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
        return array (  219 => 134,  215 => 133,  204 => 125,  200 => 124,  196 => 123,  184 => 114,  180 => 113,  167 => 103,  162 => 101,  152 => 94,  148 => 93,  135 => 83,  131 => 82,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
  <meta charset=\"utf-8\">
  <title>Innova Health</title>
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
  <meta name=\"description\" content=\"Health Care Medical Html5 Template\">
  <meta name=\"author\" content=\"Themefisher\">
  <meta name=\"generator\" content=\"Themefisher Novena HTML Template v1.0\">
  <meta name=\"theme-name\" content=\"innovahealth\" />

  <!-- Favicon -->
  <link rel=\"shortcut icon\" type=\"image/x-icon\" href=\"front-office/images/favicon.png\" />

  <!-- CSS -->
  <link rel=\"stylesheet\" href=\"front-office/plugins/bootstrap/bootstrap.min.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/icofont/icofont.min.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/slick-carousel/slick/slick.css\">
  <link rel=\"stylesheet\" href=\"front-office/plugins/slick-carousel/slick/slick-theme.css\">
  <link rel=\"stylesheet\" href=\"front-office/css/style.css\">
  <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css\">

  <style>
    .static-card {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        margin-bottom: 20px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: #fff;
    }
    .static-card .card-header {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }
    .static-card .card-icon {
        font-size: 24px;
        color: #4169E1;
        margin-right: 10px;
    }
    .static-card .card-title {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        text-decoration: none;
    }
    .static-card .card-title:hover {
        color: #4169E1;
    }
    .static-card .card-description {
        font-size: 16px;
        color: #666;
    }
  </style>
</head>

<body id=\"top\">

<header>
  <div class=\"header-top-bar\">
    <div class=\"container\">
      <div class=\"row align-items-center\">
        <div class=\"col-lg-6\">
          <ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
            <li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>Aide@InnovaHealth.com</a></li>
            <li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA</li>
          </ul>
        </div>
        <div class=\"col-lg-6 text-lg-right top-right-bar mt-2 mt-lg-0\">
          <a href=\"tel:+23-345-67890\">
            <span>Call Now :</span>
            <span class=\"h4\">823-4565-13456</span>
          </a>
        </div>
      </div>
    </div>
  </div>

 <nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
\t\t<div class=\"container\">
\t\t\t<a class=\"navbar-brand\" href=\"{{ path('app_index') }}\">
\t\t\t\t <img src=\"{{ asset('Front/images/innova.png') }}\" alt=\"Logo\" class=\"img-fluid\">
\t\t\t</a>

\t\t\t<button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
\t\t\t\taria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
\t\t\t\t<span class=\"icofont-navigation-menu\"></span>
\t\t\t</button>

\t\t\t<div class=\"collapse navbar-collapse\" id=\"navbarmain\">
\t\t\t\t<ul class=\"navbar-nav ml-auto\">
\t\t\t\t\t<li class=\"nav-item active\"><a class=\"nav-link\" href=\"{{ path('app_services') }}\">Home</a></li>
\t\t\t\t\t<a class=\"nav-link\" href=\"{{ path('app_offres') }}\">Offres</a>
\t\t\t\t\t

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"department.html\" id=\"dropdown02\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Rendez vous <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path ('add_rendezVous') }}\">To make an appointment</a></li>
\t\t\t\t\t\t
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path ('afficher_rendezVous') }}\">Requested appointments</a></li>

\t\t\t\t\t\t\t
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"Dossier Medicale.html\" id=\"dropdown03\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Dossier Medicale <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown03\">
            <li><a class=\"dropdown-item\" href=\"{{ path ('add_dossierMedicale') }}\">Ajouter Dossier Médical</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path ('afficher_dossierMedicale') }}\">Affichage des Dossiers Médicaux</a></li>
\t\t\t\t\t
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>

\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"Reclamation-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Reclamation <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path ('add_reclamation') }}\">Réclamation</a></li>
\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path ('afficher_reclamationFront') }}\">Affichage réclamations</a></li>
                           <li><a class=\"dropdown-item\" href=\"{{ path ('afficher_reponse') }}\">Affichage des Réponses</a></li>
\t\t\t\t\t\t</ul>
\t\t\t\t\t</li>
\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Contact</a></li>
          <li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Compte <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path('app_profile') }}\">Profile</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path('app_logout') }}\">Se Deconnecter</a></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
          
\t\t\t\t</ul>
        
\t\t\t</div>
\t\t</div>
\t</nav>
</header>

<!-- Slider Start -->
<section class=\"banner\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-lg-6 col-md-12 col-xl-7\">
        <div class=\"block\">
          <div class=\"divider mb-3\"></div>
          <span class=\"text-uppercase text-sm letter-spacing\">Total Health care solution</span>
          <h1 class=\"mb-3 mt-3\">Your most trusted health partner</h1>
          <p class=\"mb-4 pr-5\">A repudiandae ipsam labore ipsa voluptatum quidem quae laudantium quisquam aperiam maiores sunt fugit, deserunt rem suscipit placeat.</p>
          <div class=\"btn-container\">
            <a href=\"#\" target=\"_blank\" class=\"btn btn-main-2 btn-icon btn-round-full\">Make appoinment <i class=\"icofont-simple-right ml-2\"></i></a>
          </div>
          <!-- Gestion des services Section -->
          <div class=\"content-page mt-5\">
            <div class=\"content\">
              <div class=\"container-fluid\">
                <div class=\"row\">
                  <div class=\"col-12\">
                    <div class=\"card p-4\">
                      <h5 class=\"card-title mb-4\">Gestion des services</h5>
                      <div class=\"row\">
                        <div class=\"col-12 mb-4\">
                          <div class=\"static-card\">
                            <div class=\"card-header\">
                              <i class=\"fas fa-hospital card-icon\"></i>
                              <a href=\"#\" class=\"card-title\">Nom du Service 1</a>
                            </div>
                            <p class=\"card-description\">
                              Ce service coûte <strong>50 €</strong> et est disponible du <strong>01/01/2023</strong> au <strong>31/12/2023</strong>.
                            </p>
                          </div>
                        </div>
                        <div class=\"col-12 mb-4\">
                          <div class=\"static-card\">
                            <div class=\"card-header\">
                              <i class=\"fas fa-hospital card-icon\"></i>
                              <a href=\"#\" class=\"card-title\">Nom du Service 2</a>
                            </div>
                            <p class=\"card-description\">
                              Ce service coûte <strong>75 €</strong> et est disponible du <strong>15/03/2023</strong> au <strong>15/06/2023</strong>.
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"features\">
  <div class=\"container\">
    <div class=\"row\">
      <div class=\"col-lg-12\">
        <div class=\"feature-block d-lg-flex\">
          <div class=\"feature-item mb-5 mb-lg-0\">
            <div class=\"feature-icon mb-4\">
              <i class=\"icofont-surgeon-alt\"></i>
            </div>
            <span>24 Hours Offres</span>
            <h4 class=\"mb-3\">Online Appoinment</h4>
            <p class=\"mb-4\">Get ALl time support for emergency. We have introduced the principle of family medicine.</p>
            <a href=\"#\" class=\"btn btn-main btn-round-full\">Make a appoinment</a>
          </div>
          <div class=\"feature-item mb-5 mb-lg-0\">
            <div class=\"feature-icon mb-4\">
              <i class=\"icofont-ui-clock\"></i>
            </div>
            <span>Timing schedule</span>
            <h4 class=\"mb-3\">Working Hours</h4>
            <ul class=\"w-hours list-unstyled\">
              <li class=\"d-flex justify-content-between\">Sun - Wed : <span>8:00 - 17:00</span></li>
              <li class=\"d-flex justify-content-between\">Thu - Fri : <span>9:00 - 17:00</span></li>
              <li class=\"d-flex justify-content-between\">Sat - Sun : <span>10:00 - 17:00</span></li>
            </ul>
          </div>
          <div class=\"feature-item mb-5 mb-lg-0\">
            <div class=\"feature-icon mb-4\">
              <i class=\"icofont-support\"></i>
            </div>
            <span>Emergency Cases</span>
            <h4 class=\"mb-3\">1-800-700-6200</h4>
            <p>Get ALl time support for emergency. We have introduced the principle of family medicine. Get Conneted with us for any urgency.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section about\">
  <div class=\"container\">
    <div class=\"row align-items-center\">
      <div class=\"col-lg-4 col-sm-6\">
        <div class=\"about-img\">
          <img src=\"front-office/images/about/img-1.jpg\" alt=\"\" class=\"img-fluid\">
          <img src=\"front-office/images/about/img-2.jpg\" alt=\"\" class=\"img-fluid mt-4\">
        </div>
      </div>
      <div class=\"col-lg-4 col-sm-6\">
        <div class=\"about-img mt-4 mt-lg-0\">
          <img src=\"front-office/images/about/img-3.jpg\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-4\">
        <div class=\"about-content pl-4 mt-4 mt-lg-0\">
          <h2 class=\"title-color\">Personal care <br>& healthy living</h2>
          <p class=\"mt-4 mb-5\">We provide best leading medicle Offres Nulla perferendis veniam deleniti ipsum officia dolores repellat laudantium obcaecati neque.</p>
          <a href=\"#\" class=\"btn btn-main-2 btn-round-full btn-icon\">Offres<i class=\"icofont-simple-right ml-3\"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"cta-section\">
  <div class=\"container\">
    <div class=\"cta position-relative\">
      <div class=\"row\">
        <div class=\"col-lg-3 col-md-6 col-sm-6\">
          <div class=\"counter-stat\">
            <i class=\"icofont-doctor\"></i>
            <span class=\"h3 counter\" data-count=\"58\">0</span>k
            <p>Happy People</p>
          </div>
        </div>
        <div class=\"col-lg-3 col-md-6 col-sm-6\">
          <div class=\"counter-stat\">
            <i class=\"icofont-flag\"></i>
            <span class=\"h3 counter\" data-count=\"700\">0</span>+
            <p>Surgery Comepleted</p>
          </div>
        </div>
        <div class=\"col-lg-3 col-md-6 col-sm-6\">
          <div class=\"counter-stat\">
            <i class=\"icofont-badge\"></i>
            <span class=\"h3 counter\" data-count=\"40\">0</span>+
            <p>Expert Dossier Medicale</p>
          </div>
        </div>
        <div class=\"col-lg-3 col-md-6 col-sm-6\">
          <div class=\"counter-stat\">
            <i class=\"icofont-globe\"></i>
            <span class=\"h3 counter\" data-count=\"20\">0</span>
            <p>Worldwide Branch</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section Offres gray-bg\">
  <div class=\"container\">
    <div class=\"row justify-content-center\">
      <div class=\"col-lg-7 text-center\">
        <div class=\"section-title\">
          <h2>Award winning patient care</h2>
          <div class=\"divider mx-auto my-4\"></div>
          <p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
        </div>
      </div>
    </div>
    <div class=\"row\">
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-laboratory text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Laboratory Offres</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-heart-beat-alt text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Heart Disease</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-tooth text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Dental Care</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-crutch text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Body Surgery</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-brain-alt text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Neurology Sargery</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
      <div class=\"col-lg-4 col-md-6 col-sm-6\">
        <div class=\"Offres-item mb-4\">
          <div class=\"icon d-flex align-items-center\">
            <i class=\"icofont-dna-alt-1 text-lg\"></i>
            <h4 class=\"mt-3 mb-3\">Gynecology</h4>
          </div>
          <div class=\"content\">
            <p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section appoinment\">
  <div class=\"container\">
    <div class=\"row align-items-center\">
      <div class=\"col-lg-6\">
        <div class=\"appoinment-content\">
          <img src=\"front-office/images/about/img-3.jpg\" alt=\"\" class=\"img-fluid\">
          <div class=\"emergency\">
            <h2 class=\"text-lg\"><i class=\"icofont-phone-circle text-lg\"></i>+23 345 67980</h2>
          </div>
        </div>
      </div>
      <div class=\"col-lg-6 col-md-10\">
        <div class=\"appoinment-wrap mt-5 mt-lg-0\">
          <h2 class=\"mb-2 title-color\">Book appoinment</h2>
          <p class=\"mb-4\">Mollitia dicta commodi est recusandae iste, natus eum asperiores corrupti qui velit. Iste dolorum atque similique praesentium soluta.</p>
          <form id=\"#\" class=\"appoinment-form\" method=\"post\" action=\"#\">
            <div class=\"row\">
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <select class=\"form-control\" id=\"exampleFormControlSelect1\">
                    <option>Choose Department</option>
                    <option>Software Design</option>
                    <option>Development cycle</option>
                    <option>Software Development</option>
                    <option>Maintenance</option>
                    <option>Process Query</option>
                    <option>Cost and Duration</option>
                    <option>Modal Delivery</option>
                  </select>
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <select class=\"form-control\" id=\"exampleFormControlSelect2\">
                    <option>Select Dossier Medicale</option>
                    <option>Software Design</option>
                    <option>Development cycle</option>
                    <option>Software Development</option>
                    <option>Maintenance</option>
                    <option>Process Query</option>
                    <option>Cost and Duration</option>
                    <option>Modal Delivery</option>
                  </select>
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <input name=\"date\" id=\"date\" type=\"text\" class=\"form-control\" placeholder=\"dd/mm/yyyy\">
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <input name=\"time\" id=\"time\" type=\"text\" class=\"form-control\" placeholder=\"Time\">
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <input name=\"name\" id=\"name\" type=\"text\" class=\"form-control\" placeholder=\"Full Name\">
                </div>
              </div>
              <div class=\"col-lg-6\">
                <div class=\"form-group\">
                  <input name=\"phone\" id=\"phone\" type=\"number\" class=\"form-control\" placeholder=\"Phone Number\">
                </div>
              </div>
            </div>
            <div class=\"form-group-2 mb-4\">
              <textarea name=\"message\" id=\"message\" class=\"form-control\" rows=\"6\" placeholder=\"Your Message\"></textarea>
            </div>
            <a class=\"btn btn-main btn-round-full\" href=\"#\">Make Appoinment <i class=\"icofont-simple-right ml-2\"></i></a>
          </form>
        </div>
      </div>
    </div>
  </section>

<section class=\"section testimonial-2 gray-bg\">
  <div class=\"container\">
    <div class=\"row justify-content-center\">
      <div class=\"col-lg-7\">
        <div class=\"section-title text-center\">
          <h2>We served over 5000+ Patients</h2>
          <div class=\"divider mx-auto my-4\"></div>
          <p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
        </div>
      </div>
    </div>
    <div class=\"row align-items-center\">
      <div class=\"col-lg-12 testimonial-wrap-2\">
        <div class=\"testimonial-block style-2 gray-bg\">
          <i class=\"icofont-quote-right\"></i>
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb1.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Amazing Offres!</h4>
            <span>John Partho</span>
            <p>They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
        </div>
        <div class=\"testimonial-block style-2 gray-bg\">
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb2.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Expert Dossier Medicale!</h4>
            <span>Mullar Sarth</span>
            <p>They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
          <i class=\"icofont-quote-right\"></i>
        </div>
        <div class=\"testimonial-block style-2 gray-bg\">
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb3.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Good Support!</h4>
            <span>Kolis Mullar</span>
            <p>They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
          <i class=\"icofont-quote-right\"></i>
        </div>
        <div class=\"testimonial-block style-2 gray-bg\">
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb4.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Nice Environment!</h4>
            <span>Partho Sarothi</span>
            <p class=\"mt-4\">They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
          <i class=\"icofont-quote-right\"></i>
        </div>
        <div class=\"testimonial-block style-2 gray-bg\">
          <div class=\"testimonial-thumb\">
            <img src=\"front-office/images/team/test-thumb1.jpg\" alt=\"\" class=\"img-fluid\">
          </div>
          <div class=\"client-info\">
            <h4>Modern Offres!</h4>
            <span>Kolis Mullar</span>
            <p>They provide great Offres facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.</p>
          </div>
          <i class=\"icofont-quote-right\"></i>
        </div>
      </div>
    </div>
  </div>
</section>

<section class=\"section clients\">
  <div class=\"container\">
    <div class=\"row justify-content-center\">
      <div class=\"col-lg-7\">
        <div class=\"section-title text-center\">
          <h2>Partners who support us</h2>
          <div class=\"divider mx-auto my-4\"></div>
          <p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
        </div>
      </div>
    </div>
    <div class=\"row clients-logo\">
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/1.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/2.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/3.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/4.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/5.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/6.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/3.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/4.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/5.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
      <div class=\"col-lg-2\">
        <div class=\"client-thumb\">
          <img src=\"front-office/images/about/6.png\" alt=\"\" class=\"img-fluid\">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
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
            Copyright © 2024, Designed & Developed by <a href=\"https://themefisher.com/\">Themefisher</a>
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

<!-- Scripts -->
<script src=\"front-office/plugins/jquery/jquery.js\"></script>
<script src=\"front-office/plugins/bootstrap/bootstrap.min.js\"></script>
<script src=\"front-office/plugins/slick-carousel/slick/slick.min.js\"></script>
<script src=\"front-office/plugins/shuffle/shuffle.min.js\"></script>
<script src=\"https://maps.googleapis.com/maps/api/js?key=AIzaSyAkeLMlsiwzp6b3Gnaxd86lvakimwGA6UA\"></script>
<script src=\"front-office/plugins/google-map/gmap.js\"></script>
<script src=\"front-office/js/script.js\"></script>

</body>
</html>", "services/index.html.twig", "C:\\Users\\bilel\\Downloads\\InnovaHealth-newbranch\\InnovaHealth-newbranch\\templates\\services\\index.html.twig");
    }
}
