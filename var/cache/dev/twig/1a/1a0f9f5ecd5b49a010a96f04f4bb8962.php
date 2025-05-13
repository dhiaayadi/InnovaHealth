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

/* admin.html.twig */
class __TwigTemplate_51630d021554e1ec7203a811125df3de extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin.html.twig"));

        // line 1
        yield "
<!DOCTYPE html>
<html lang=\"fr\" dir=\"ltr\">

<head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
    <title>Formation Form - Sleek Admin Dashboard</title>

    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />
    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />

    <!-- PLUGINS CSS STYLE -->
    <link href=\"/back-office/plugins/simplebar/simplebar.css\" rel=\"stylesheet\" />
    <link href=\"/back-office/plugins/nprogress/nprogress.css\" rel=\"stylesheet\" />
  
    <!-- No Extra plugin used -->
    <link href='/back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css' rel='stylesheet'>
    <link href='/back-office/plugins/daterangepicker/daterangepicker.css' rel='stylesheet'>
    
    
    <link href='/back-office/plugins/toastr/toastr.min.css' rel='stylesheet'>
    
    
    
    
    
    

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"/back-office/css/sleek.css\" />
  
    <!-- FAVICON -->
    <link href=\"/back-office/img/favicon.png\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"/back-office/plugins/nprogress/nprogress.js\"></script>
</head>

<body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
  

    <!-- ==================================== ——— WRAPPER ===================================== -->
    <div class=\"wrapper\">
        <!-- Github Link -->
      
        <!-- ==================================== ——— LEFT SIDEBAR WITH OUT FOOTER ===================================== -->
        <aside class=\"left-sidebar bg-sidebar\">
            <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
                <!-- Application Brand -->
                <div class=\"app-brand\">
                    <a href=\"/\">
                        <svg class=\"brand-icon\" xmlns=\"http://www.w3.org/2000/svg\" preserveAspectRatio=\"xMidYMid\" width=\"30\" height=\"33\" viewBox=\"0 0 30 33\">
                            <g fill=\"none\" fill-rule=\"evenodd\">
                                <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                                <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                            </g>
                        </svg>
                        <span class=\"brand-name text-truncate\">Sleek Dashboard</span>
                    </a>
                </div>

                <!-- Sidebar Menu -->
                <div class=\"\" data-simplebar style=\"height: 100%;\">
                    <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                        <!-- Sidebar items here -->
                        
                        <li class=\"has-sub\">
                            <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#formations\" aria-expanded=\"false\" aria-controls=\"formations\">
                                <i class=\"mdi mdi-email-mark-as-unread\"></i>
                                <span class=\"nav-text\">Gestion Reclamation</span> <b class=\"caret\"></b>
                            </a>
                            <ul class=\"collapse\" id=\"formations\" data-parent=\"#sidebar-menu\">
                                <div class=\"sub-menu\">
                                  
                                    <li>
                                        <a href=\"/afficher_reclamation\">Afficher les reclamtions</a>
                                    </li>
                                    <li>
                                        <a href=\"/afficher_reponseAdmin\">Afficher les reponses</a>
                                    </li>
                                    
                                </div>
                            </ul>
                        </li>   
                    </ul>
                </div>

                <!-- Sidebar Footer -->
                <div class=\"sidebar-footer\">
                    <hr class=\"separator mb-0\" />
                    <div class=\"sidebar-footer-content\">
                       
                        <h6 class=\"text-uppercase\">Administration</h6>
                       
                    </div>
                </div>
            </div>
        </aside>

        <!-- ==================================== ——— PAGE WRAPPER ===================================== -->
        <div class=\"page-wrapper\">
            <!-- Header -->
            <header class=\"main-header\" id=\"header\">
                <nav class=\"navbar navbar-static-top navbar-expand-lg\">
                    <!-- Sidebar toggle button -->
                    <button id=\"sidebar-toggler\" class=\"sidebar-toggle\">
                        <span class=\"sr-only\">Toggle navigation</span>
                    </button>
                    <!-- Search form -->
                    <div class=\"search-form d-none d-lg-inline-block\">
                        <div class=\"input-group\">
                            <button type=\"button\" name=\"search\" id=\"search-btn\" class=\"btn btn-flat\">
                                <i class=\"mdi mdi-magnify\"></i>
                            </button>
                            <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\" autofocus autocomplete=\"off\" />
                        </div>
                        <div id=\"search-results-container\">
                            <ul id=\"search-results\"></ul>
                        </div>
                    </div>

                    <div class=\"navbar-right\">
                        <ul class=\"nav navbar-nav\">
                            <!-- Notifications and User Account dropdowns here -->
                        </ul>
                    </div>
                </nav>
            </header>

            <!-- ==================================== ——— CONTENT WRAPPER ===================================== -->
            <div class=\"content-wrapper\">
                <div class=\"content\">
                    <div class=\"row\">
                        <div class=\"col-lg-8 mx-auto\">
                            <div class=\"card card-default\">
                              ";
        // line 147
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 148
        yield "                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Javascript -->
    <script src=\"/back-office/plugins/jquery/jquery.min.js\"></script>
    <script src=\"/back-office/plugins/bootstrap/js/bootstrap.bundle.min.js\"></script>
    <script src=\"/back-office/plugins/simplebar/simplebar.min.js\"></script>
 
    <script src='/back-office/plugins/charts/Chart.min.js'></script>
    <script src='/back-office/js/chart.js'></script>

    
    

    <script src='/back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js'></script>
    <script src='/back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js'></script>
    <script src='/back-office/js/vector-map.js'></script>

    <script src='/back-office/plugins/daterangepicker/moment.min.js'></script>
    <script src='/back-office/plugins/daterangepicker/daterangepicker.js'></script>
    <script src='/back-office/js/date-range.js'></script>

    

    
    
    
    

    <script src='/back-office/plugins/toastr/toastr.min.js'></script>

    

    
    
    

    
    

    

    <script src=\"/back-office/js/sleek.js\"></script>
  <link href=\"/back-office/options/optionswitch.css\" rel=\"stylesheet\">
<script src=\"/back-office/options/optionswitcher.js\"></script>
</body>

</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 147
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  263 => 147,  199 => 148,  197 => 147,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("
<!DOCTYPE html>
<html lang=\"fr\" dir=\"ltr\">

<head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
    <title>Formation Form - Sleek Admin Dashboard</title>

    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />
    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />

    <!-- PLUGINS CSS STYLE -->
    <link href=\"/back-office/plugins/simplebar/simplebar.css\" rel=\"stylesheet\" />
    <link href=\"/back-office/plugins/nprogress/nprogress.css\" rel=\"stylesheet\" />
  
    <!-- No Extra plugin used -->
    <link href='/back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css' rel='stylesheet'>
    <link href='/back-office/plugins/daterangepicker/daterangepicker.css' rel='stylesheet'>
    
    
    <link href='/back-office/plugins/toastr/toastr.min.css' rel='stylesheet'>
    
    
    
    
    
    

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"/back-office/css/sleek.css\" />
  
    <!-- FAVICON -->
    <link href=\"/back-office/img/favicon.png\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"/back-office/plugins/nprogress/nprogress.js\"></script>
</head>

<body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
  

    <!-- ==================================== ——— WRAPPER ===================================== -->
    <div class=\"wrapper\">
        <!-- Github Link -->
      
        <!-- ==================================== ——— LEFT SIDEBAR WITH OUT FOOTER ===================================== -->
        <aside class=\"left-sidebar bg-sidebar\">
            <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
                <!-- Application Brand -->
                <div class=\"app-brand\">
                    <a href=\"/\">
                        <svg class=\"brand-icon\" xmlns=\"http://www.w3.org/2000/svg\" preserveAspectRatio=\"xMidYMid\" width=\"30\" height=\"33\" viewBox=\"0 0 30 33\">
                            <g fill=\"none\" fill-rule=\"evenodd\">
                                <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                                <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                            </g>
                        </svg>
                        <span class=\"brand-name text-truncate\">Sleek Dashboard</span>
                    </a>
                </div>

                <!-- Sidebar Menu -->
                <div class=\"\" data-simplebar style=\"height: 100%;\">
                    <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                        <!-- Sidebar items here -->
                        
                        <li class=\"has-sub\">
                            <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#formations\" aria-expanded=\"false\" aria-controls=\"formations\">
                                <i class=\"mdi mdi-email-mark-as-unread\"></i>
                                <span class=\"nav-text\">Gestion Reclamation</span> <b class=\"caret\"></b>
                            </a>
                            <ul class=\"collapse\" id=\"formations\" data-parent=\"#sidebar-menu\">
                                <div class=\"sub-menu\">
                                  
                                    <li>
                                        <a href=\"/afficher_reclamation\">Afficher les reclamtions</a>
                                    </li>
                                    <li>
                                        <a href=\"/afficher_reponseAdmin\">Afficher les reponses</a>
                                    </li>
                                    
                                </div>
                            </ul>
                        </li>   
                    </ul>
                </div>

                <!-- Sidebar Footer -->
                <div class=\"sidebar-footer\">
                    <hr class=\"separator mb-0\" />
                    <div class=\"sidebar-footer-content\">
                       
                        <h6 class=\"text-uppercase\">Administration</h6>
                       
                    </div>
                </div>
            </div>
        </aside>

        <!-- ==================================== ——— PAGE WRAPPER ===================================== -->
        <div class=\"page-wrapper\">
            <!-- Header -->
            <header class=\"main-header\" id=\"header\">
                <nav class=\"navbar navbar-static-top navbar-expand-lg\">
                    <!-- Sidebar toggle button -->
                    <button id=\"sidebar-toggler\" class=\"sidebar-toggle\">
                        <span class=\"sr-only\">Toggle navigation</span>
                    </button>
                    <!-- Search form -->
                    <div class=\"search-form d-none d-lg-inline-block\">
                        <div class=\"input-group\">
                            <button type=\"button\" name=\"search\" id=\"search-btn\" class=\"btn btn-flat\">
                                <i class=\"mdi mdi-magnify\"></i>
                            </button>
                            <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\" autofocus autocomplete=\"off\" />
                        </div>
                        <div id=\"search-results-container\">
                            <ul id=\"search-results\"></ul>
                        </div>
                    </div>

                    <div class=\"navbar-right\">
                        <ul class=\"nav navbar-nav\">
                            <!-- Notifications and User Account dropdowns here -->
                        </ul>
                    </div>
                </nav>
            </header>

            <!-- ==================================== ——— CONTENT WRAPPER ===================================== -->
            <div class=\"content-wrapper\">
                <div class=\"content\">
                    <div class=\"row\">
                        <div class=\"col-lg-8 mx-auto\">
                            <div class=\"card card-default\">
                              {% block body %}{% endblock %}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Javascript -->
    <script src=\"/back-office/plugins/jquery/jquery.min.js\"></script>
    <script src=\"/back-office/plugins/bootstrap/js/bootstrap.bundle.min.js\"></script>
    <script src=\"/back-office/plugins/simplebar/simplebar.min.js\"></script>
 
    <script src='/back-office/plugins/charts/Chart.min.js'></script>
    <script src='/back-office/js/chart.js'></script>

    
    

    <script src='/back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js'></script>
    <script src='/back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js'></script>
    <script src='/back-office/js/vector-map.js'></script>

    <script src='/back-office/plugins/daterangepicker/moment.min.js'></script>
    <script src='/back-office/plugins/daterangepicker/daterangepicker.js'></script>
    <script src='/back-office/js/date-range.js'></script>

    

    
    
    
    

    <script src='/back-office/plugins/toastr/toastr.min.js'></script>

    

    
    
    

    
    

    

    <script src=\"/back-office/js/sleek.js\"></script>
  <link href=\"/back-office/options/optionswitch.css\" rel=\"stylesheet\">
<script src=\"/back-office/options/optionswitcher.js\"></script>
</body>

</html>
", "admin.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\admin.html.twig");
    }
}
