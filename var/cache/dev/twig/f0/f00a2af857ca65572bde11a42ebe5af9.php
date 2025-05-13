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

/* Back office/add_user.html.twig */
class __TwigTemplate_f553c79dbcca83988863a143273e9751 extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Back office/add_user.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Back office/add_user.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\" dir=\"ltr\">
  <head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
  
    <!-- theme meta -->
    <meta name=\"theme-name\" content=\"sleek\" />
    
    <title>InnovaHealth - Administration</title>
    
    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link rel=\"stylesheet\" href=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/simplebar/simplebar.css"), "html", null, true);
        yield "\"/>
    <link rel=\"stylesheet\" href=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/nprogress/nprogress.css"), "html", null, true);
        yield "\" />
  
    <!-- No Extra plugin used -->
    <link rel=\"stylesheet\" href=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jvectormap/jquery-jvectormap-2.0.3.css"), "html", null, true);
        yield "\">
    <link rel=\"stylesheet\" href=\"";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/daterangepicker/daterangepicker.css"), "html", null, true);
        yield "\">
    
    
    <link rel=\"stylesheet\" href=\"";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/toastr/toastr.min.css"), "html", null, true);
        yield "\">
    
    
    
    
    
    

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/css/sleek.css"), "html", null, true);
        yield "\" />
  
    <!-- FAVICON -->
    <link href=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/img/favicon.png"), "html", null, true);
        yield "\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/nprogress/nprogress.js"), "html", null, true);
        yield "\"></script>
  </head>

  <body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
      NProgress.configure({ showSpinner: false });
      NProgress.start();
    </script>

    <div id=\"toaster\"></div>

    <!-- ====================================
    ——— WRAPPER
    ===================================== -->
    <div class=\"wrapper\">

      <!-- Github Link -->
      <a href=\"https://github.com/tafcoder/sleek-dashboard\"  target=\"_blank\" class=\"github-link\">
        <svg width=\"70\" height=\"70\" viewBox=\"0 0 250 250\" aria-hidden=\"true\">
          <defs>
            <linearGradient id=\"grad1\" x1=\"0%\" y1=\"75%\" x2=\"100%\" y2=\"0%\">
              <stop offset=\"0%\" style=\"stop-color:#896def;stop-opacity:1\" />
              <stop offset=\"100%\" style=\"stop-color:#482271;stop-opacity:1\" />
            </linearGradient>
          </defs>
          <path d=\"M 0,0 L115,115 L115,115 L142,142 L250,250 L250,0 Z\" fill=\"url(#grad1)\"></path>
        </svg>
        <i class=\"mdi mdi-github-circle\"></i>
      </a>




        <!-- ====================================
          ——— LEFT SIDEBAR WITH OUT FOOTER
        ===================================== -->
        <aside class=\"left-sidebar bg-sidebar\">
          <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
            <!-- Aplication Brand -->
            <div class=\"app-brand\">
              <a href=\"";
        // line 90
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
        yield "\" title=\"Sleek Dashboard\">
                <svg
                  class=\"brand-icon\"
                  xmlns=\"http://www.w3.org/2000/svg\"
                  preserveAspectRatio=\"xMidYMid\"
                  width=\"30\"
                  height=\"33\"
                  viewBox=\"0 0 30 33\">
                  <g fill=\"none\" fill-rule=\"evenodd\">
                    <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                    <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                  </g>
                </svg>

                <span class=\"brand-name text-truncate\">Innova Health</span>
              </a>
            </div>

            <!-- begin sidebar scrollbar -->
            <div class=\"\" data-simplebar style=\"height: 100%;\">
              <!-- sidebar menu -->
              <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                

                  

                <!-- <li class=\"section-title\">
                  UI Elements
                </li> -->

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#components\"
                    aria-expanded=\"false\" aria-controls=\"components\">
                    <i class=\"mdi mdi-folder-multiple-outline\"></i>
                    <span class=\"nav-text\">Utilisateurs</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse \" id=\"components\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"";
        // line 130
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_users");
        yield "\">
                          <span class=\"nav-text\">Liste des Utilisateurs</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\"   href=\"";
        // line 136
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_add_user");
        yield "\"\">
                          <span class=\"nav-text\">Ajouter utilisateur</span>
                        </a>
                      </li>

                      

                
                

               

               
                

             

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#pages\"
                    aria-expanded=\"false\" aria-controls=\"pages\">
                    
                    
                  </a>

                  <ul class=\"collapse \" id=\"pages\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu \">
                    
                      

                        <ul class=\"collapse \" id=\"authentication\">
                          <div class=\"sub-menu\">
                            <li class=\"\">
                              <a href=\"sign-in.html\">Sign In</a>
                            </li>

                           <li class=\"\">
                              <a href=\"sign-up.html\">Sign Up</a>
                            </li>
                          </div>
                        </ul>
                      </li>

                     

                        <ul class=\"collapse \" id=\"others\">
                          <div class=\"sub-menu\">
                            <li class=\"\">
                              <a href=\"invoice.html\">Invoice</a>
                            </li>

                           <li class=\"\">
                              <a href=\"404.html\">404 Page</a>
                            </li>
                          </div>
                        </ul>
                      </li>
                    </div>
                  </ul>
                </li>

              
                      

                       
                      

                        

                <!-- <li class=\"section-title\">
                  Documentation
                </li> -->
              </ul>
            </div>

           
        </aside>


          <!-- ====================================
        ——— PAGE WRAPPER
        ===================================== -->
        <div class=\"page-wrapper\">
          
          <!-- Header -->
          <header class=\"main-header \" id=\"header\">
            <nav class=\"navbar navbar-static-top navbar-expand-lg\">
              <!-- Sidebar toggle button -->
              <button id=\"sidebar-toggler\" class=\"sidebar-toggle\">
                <span class=\"sr-only\">Toggle navigation</span>
              </button>
              <!-- search form -->
              <div class=\"search-form d-none d-lg-inline-block\">
                <div class=\"input-group\">
                  <button type=\"button\" name=\"search\" id=\"search-btn\" class=\"btn btn-flat\">
                    <i class=\"mdi mdi-magnify\"></i>
                  </button>
                  <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\"
                    autofocus autocomplete=\"off\" />
                </div>
                <div id=\"search-results-container\">
                  <ul id=\"search-results\"></ul>
                </div>
              </div>

              <div class=\"navbar-right \">
                <ul class=\"nav navbar-nav\">
                  <li class=\"dropdown notifications-menu custom-dropdown\">
                    <button class=\"dropdown-toggle notify-toggler custom-dropdown-toggler\">
                      <i class=\"mdi mdi-bell-outline\"></i>
                    </button>

                    <div class=\"card card-default dropdown-notify dropdown-menu-right mb-0\">
                      <div class=\"card-header card-header-border-bottom px-3\">
                        <h2>Notifications</h2>
                      </div>

                      <div class=\"card-body px-0 py-3\">
                        <ul class=\"nav nav-tabs nav-style-border p-0 justify-content-between\" id=\"myTab\" role=\"tablist\">
                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link active pb-3\" id=\"home2-tab\" data-toggle=\"tab\" href=\"#home2\" role=\"tab\" aria-controls=\"home2\" aria-selected=\"true\">All (11)</a>
                          </li>

                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link pb-3\" id=\"profile2-tab\" data-toggle=\"tab\" href=\"#profile2\" role=\"tab\" aria-controls=\"profile2\" aria-selected=\"false\">Msgs (6)</a>
                          </li>

                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link pb-3\" id=\"contact2-tab\" data-toggle=\"tab\" href=\"#contact2\" role=\"tab\" aria-controls=\"contact2\" aria-selected=\"false\">Others (5)</a>
                          </li>
                        </ul>

                        <div class=\"tab-content\" id=\"myTabContent3\">
                          <div class=\"tab-pane fade show active\" id=\"home2\" role=\"tabpanel\" aria-labelledby=\"home2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"";
        // line 273
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/img/user/u2.jpg"), "html", null, true);
        yield "\" alt=\"Image\">
                                    <span class=\"status away\"></span> 
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Aaren</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification media-active\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"";
        // line 292
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/img/user/u1.jpg"), "html", null, true);
        yield "\" alt=\"Image\">
                                    <span class=\"status active\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Abril</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-white\">
                                        <i class=\"mdi mdi-clock-outline\"></i> Just now...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u5.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Emma</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification event-active\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white\">
                                    <i class=\"mdi mdi-calendar-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">New event added</h4>
                                      <p class=\"last-msg font-size-14\">03/Jan/2020 (1pm - 2pm)</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 10 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white\">
                                    <i class=\"mdi mdi-chart-areaspline font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Sales report</h4>
                                      <p class=\"last-msg font-size-14\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white\">
                                    <i class=\"mdi mdi-account-multiple-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Add request</h4>
                                      <p class=\"last-msg font-size-14\">Add Dany Jones as your contact consequat nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim.</p>

                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-success\">Accept</button>
                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-secondary\">Delete</button>

                                      <span class=\"font-size-12 font-weight-medium text-secondary d-block\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 5 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white\">
                                    <i class=\"mdi mdi-server-network-off font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Server overloaded</h4>
                                      <p class=\"last-msg font-size-14\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white\">
                                    <i class=\"mdi mdi-playlist-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Task complete</h4>
                                      <p class=\"last-msg font-size-14\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 2 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                            </ul>
                          </div>

                          <div class=\"tab-pane fade\" id=\"profile2\" role=\"tabpanel\" aria-labelledby=\"profile2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u6.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">William</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u7.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Camble</h4>
                                      <p class=\"last-msg\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification media-active\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u1.jpg\" alt=\"Image\">
                                    <span class=\"status active\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Abril</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-white\">
                                        <i class=\"mdi mdi-clock-outline\"></i> Just now...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u2.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Aaren</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u5.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Emma</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                            </ul>
                          </div>

                          <div class=\"tab-pane fade\" id=\"contact2\" role=\"tabpanel\" aria-labelledby=\"contact2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification event-active\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white\">
                                    <i class=\"mdi mdi-calendar-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">New event added</h4>
                                      <p class=\"last-msg font-size-14\">03/Jan/2020 (1pm - 2pm)</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 10 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white\">
                                    <i class=\"mdi mdi-chart-areaspline font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Sales report</h4>
                                      <p class=\"last-msg font-size-14\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white\">
                                    <i class=\"mdi mdi-account-multiple-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Add request</h4>
                                      <p class=\"last-msg font-size-14\">Add Dany Jones as your contact consequat nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim.</p>

                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-success\">Accept</button>
                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-secondary\">Delete</button>

                                      <span class=\"font-size-12 font-weight-medium text-secondary d-block\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 5 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white\">
                                    <i class=\"mdi mdi-server-network-off font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Server overloaded</h4>
                                      <p class=\"last-msg font-size-14\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white\">
                                    <i class=\"mdi mdi-playlist-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Task complete</h4>
                                      <p class=\"last-msg font-size-14\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 2 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>

                    <ul class=\"dropdown-menu dropdown-menu-right d-none\">
                      <li class=\"dropdown-header\">You have 5 notifications</li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-plus\"></i> New user registered
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 10 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-remove\"></i> User deleted
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 07 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-chart-areaspline\"></i> Sales report is ready
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 12 PM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-supervisor\"></i> New client
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 10 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-server-network-off\"></i> Server overloaded
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 05 AM</span>
                        </a>
                      </li>
                      <li class=\"dropdown-footer\">
                        <a class=\"text-center\" href=\"#\"> View All </a>
                      </li>
                    </ul>
                  </li>
                  <li class=\"right-sidebar-in right-sidebar-2-menu\">
                    <i class=\"mdi mdi-settings mdi-spin\"></i>
                  </li>
                 
                    
                </ul>
              </div>
            </nav>
          </header>

          
          <!-- ====================================
          ——— CONTENT WRAPPER
          ===================================== -->
       ";
        // line 695
        yield "<div class=\"container\">
    <h1>Ajouter un utilisateur</h1>
    ";
        // line 697
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 697, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "
        <div class=\"form-group\">
            ";
        // line 699
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 699, $this->source); })()), "nom", [], "any", false, false, false, 699), 'label');
        yield "
            ";
        // line 700
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 700, $this->source); })()), "nom", [], "any", false, false, false, 700), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 701
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 701, $this->source); })()), "nom", [], "any", false, false, false, 701), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 704
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 704, $this->source); })()), "prenom", [], "any", false, false, false, 704), 'label');
        yield "
            ";
        // line 705
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 705, $this->source); })()), "prenom", [], "any", false, false, false, 705), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 706
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 706, $this->source); })()), "prenom", [], "any", false, false, false, 706), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 709
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 709, $this->source); })()), "email", [], "any", false, false, false, 709), 'label');
        yield "
            ";
        // line 710
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 710, $this->source); })()), "email", [], "any", false, false, false, 710), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 711
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 711, $this->source); })()), "email", [], "any", false, false, false, 711), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 714
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 714, $this->source); })()), "type", [], "any", false, false, false, 714), 'label');
        yield "
            ";
        // line 715
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 715, $this->source); })()), "type", [], "any", false, false, false, 715), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 716
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 716, $this->source); })()), "type", [], "any", false, false, false, 716), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 719
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 719, $this->source); })()), "age", [], "any", false, false, false, 719), 'label');
        yield "
            ";
        // line 720
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 720, $this->source); })()), "age", [], "any", false, false, false, 720), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 721
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 721, $this->source); })()), "age", [], "any", false, false, false, 721), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 724
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 724, $this->source); })()), "numerotelephone", [], "any", false, false, false, 724), 'label');
        yield "
            ";
        // line 725
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 725, $this->source); })()), "numerotelephone", [], "any", false, false, false, 725), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 726
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 726, $this->source); })()), "numerotelephone", [], "any", false, false, false, 726), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 729
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 729, $this->source); })()), "plainPassword", [], "any", false, false, false, 729), 'label');
        yield "
            ";
        // line 730
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 730, $this->source); })()), "plainPassword", [], "any", false, false, false, 730), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 731
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 731, $this->source); })()), "plainPassword", [], "any", false, false, false, 731), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 734
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 734, $this->source); })()), "agreeTerms", [], "any", false, false, false, 734), 'label');
        yield "
            ";
        // line 735
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 735, $this->source); })()), "agreeTerms", [], "any", false, false, false, 735), 'widget');
        yield "
            ";
        // line 736
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 736, $this->source); })()), "agreeTerms", [], "any", false, false, false, 736), 'errors');
        yield "
        </div>
        <div class=\"form-footer pt-4 pt-5 mt-4 border-top\">
\t\t\t\t\t\t<button type=\"submit\" class=\"btn btn-primary btn-default\">Submit</button>
\t\t\t\t\t\t<button type=\"submit\" class=\"btn btn-secondary btn-default\">Cancel</button>
\t\t\t\t\t</div>
    ";
        // line 742
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["addUserForm"]) || array_key_exists("addUserForm", $context) ? $context["addUserForm"] : (function () { throw new RuntimeError('Variable "addUserForm" does not exist.', 742, $this->source); })()), 'form_end');
        yield "
</div>
";
        // line 744
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 746
        yield "


\t\t
    </div> <!-- End Content Wrapper -->
    
    
    <!-- Footer -->
    <footer class=\"footer mt-auto\">
      <div class=\"copyright bg-white\">
        <p>
          Copyright &copy; <span id=\"copy-year\"></span> a template by <a class=\"text-primary\" href=\"https://themefisher.com\" target=\"_blank\">Themefisher</a>.
        </p>
      </div>
      <script>
        var d = new Date();
        var year = d.getFullYear();
        document.getElementById(\"copy-year\").innerHTML = year;
      </script>
    </footer>

    </div> <!-- End Page Wrapper -->
  </div> <!-- End Wrapper -->
    <!-- <script type=\"module\">
      import 'https://cdn.jsdelivr.net/npm/@pwabuilder/pwaupdate';
      const el = document.createElement('pwa-update');
      document.body.appendChild(el);
    </script> -->
    <!-- Javascript -->
    <script src=\"";
        // line 775
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 776
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 777
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 778
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 779
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 780
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 781
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 782
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 783
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 784
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 785
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src='\"";
        // line 786
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"assets/js/sleek.js\"></script>
  <link href=\"assets/options/optionswitch.css\" rel=\"stylesheet\">
<script src=\"assets/options/optionswitcher.js\"></script>
</body>
</html>

";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 744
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Back office/add_user.html.twig";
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
        return array (  1008 => 744,  989 => 786,  985 => 785,  981 => 784,  977 => 783,  973 => 782,  969 => 781,  965 => 780,  961 => 779,  957 => 778,  953 => 777,  949 => 776,  945 => 775,  914 => 746,  912 => 744,  907 => 742,  898 => 736,  894 => 735,  890 => 734,  884 => 731,  880 => 730,  876 => 729,  870 => 726,  866 => 725,  862 => 724,  856 => 721,  852 => 720,  848 => 719,  842 => 716,  838 => 715,  834 => 714,  828 => 711,  824 => 710,  820 => 709,  814 => 706,  810 => 705,  806 => 704,  800 => 701,  796 => 700,  792 => 699,  787 => 697,  783 => 695,  378 => 292,  356 => 273,  216 => 136,  207 => 130,  164 => 90,  121 => 50,  108 => 40,  102 => 37,  90 => 28,  84 => 25,  80 => 24,  74 => 21,  70 => 20,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\" dir=\"ltr\">
  <head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
  
    <!-- theme meta -->
    <meta name=\"theme-name\" content=\"sleek\" />
    
    <title>InnovaHealth - Administration</title>
    
    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/simplebar/simplebar.css')}}\"/>
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/nprogress/nprogress.css')}}\" />
  
    <!-- No Extra plugin used -->
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/jvectormap/jquery-jvectormap-2.0.3.css')}}\">
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/daterangepicker/daterangepicker.css')}}\">
    
    
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/toastr/toastr.min.css')}}\">
    
    
    
    
    
    

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"{{ asset('Back/css/sleek.css')}}\" />
  
    <!-- FAVICON -->
    <link href=\"{{ asset('Back/img/favicon.png')}}\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"{{ asset('Back/plugins/nprogress/nprogress.js')}}\"></script>
  </head>

  <body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
      NProgress.configure({ showSpinner: false });
      NProgress.start();
    </script>

    <div id=\"toaster\"></div>

    <!-- ====================================
    ——— WRAPPER
    ===================================== -->
    <div class=\"wrapper\">

      <!-- Github Link -->
      <a href=\"https://github.com/tafcoder/sleek-dashboard\"  target=\"_blank\" class=\"github-link\">
        <svg width=\"70\" height=\"70\" viewBox=\"0 0 250 250\" aria-hidden=\"true\">
          <defs>
            <linearGradient id=\"grad1\" x1=\"0%\" y1=\"75%\" x2=\"100%\" y2=\"0%\">
              <stop offset=\"0%\" style=\"stop-color:#896def;stop-opacity:1\" />
              <stop offset=\"100%\" style=\"stop-color:#482271;stop-opacity:1\" />
            </linearGradient>
          </defs>
          <path d=\"M 0,0 L115,115 L115,115 L142,142 L250,250 L250,0 Z\" fill=\"url(#grad1)\"></path>
        </svg>
        <i class=\"mdi mdi-github-circle\"></i>
      </a>




        <!-- ====================================
          ——— LEFT SIDEBAR WITH OUT FOOTER
        ===================================== -->
        <aside class=\"left-sidebar bg-sidebar\">
          <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
            <!-- Aplication Brand -->
            <div class=\"app-brand\">
              <a href=\"{{ path('app_admin_dashboard')}}\" title=\"Sleek Dashboard\">
                <svg
                  class=\"brand-icon\"
                  xmlns=\"http://www.w3.org/2000/svg\"
                  preserveAspectRatio=\"xMidYMid\"
                  width=\"30\"
                  height=\"33\"
                  viewBox=\"0 0 30 33\">
                  <g fill=\"none\" fill-rule=\"evenodd\">
                    <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                    <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                  </g>
                </svg>

                <span class=\"brand-name text-truncate\">Innova Health</span>
              </a>
            </div>

            <!-- begin sidebar scrollbar -->
            <div class=\"\" data-simplebar style=\"height: 100%;\">
              <!-- sidebar menu -->
              <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                

                  

                <!-- <li class=\"section-title\">
                  UI Elements
                </li> -->

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#components\"
                    aria-expanded=\"false\" aria-controls=\"components\">
                    <i class=\"mdi mdi-folder-multiple-outline\"></i>
                    <span class=\"nav-text\">Utilisateurs</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse \" id=\"components\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"{{ path('app_admin_users') }}\">
                          <span class=\"nav-text\">Liste des Utilisateurs</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\"   href=\"{{ path('app_admin_add_user') }}\"\">
                          <span class=\"nav-text\">Ajouter utilisateur</span>
                        </a>
                      </li>

                      

                
                

               

               
                

             

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#pages\"
                    aria-expanded=\"false\" aria-controls=\"pages\">
                    
                    
                  </a>

                  <ul class=\"collapse \" id=\"pages\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu \">
                    
                      

                        <ul class=\"collapse \" id=\"authentication\">
                          <div class=\"sub-menu\">
                            <li class=\"\">
                              <a href=\"sign-in.html\">Sign In</a>
                            </li>

                           <li class=\"\">
                              <a href=\"sign-up.html\">Sign Up</a>
                            </li>
                          </div>
                        </ul>
                      </li>

                     

                        <ul class=\"collapse \" id=\"others\">
                          <div class=\"sub-menu\">
                            <li class=\"\">
                              <a href=\"invoice.html\">Invoice</a>
                            </li>

                           <li class=\"\">
                              <a href=\"404.html\">404 Page</a>
                            </li>
                          </div>
                        </ul>
                      </li>
                    </div>
                  </ul>
                </li>

              
                      

                       
                      

                        

                <!-- <li class=\"section-title\">
                  Documentation
                </li> -->
              </ul>
            </div>

           
        </aside>


          <!-- ====================================
        ——— PAGE WRAPPER
        ===================================== -->
        <div class=\"page-wrapper\">
          
          <!-- Header -->
          <header class=\"main-header \" id=\"header\">
            <nav class=\"navbar navbar-static-top navbar-expand-lg\">
              <!-- Sidebar toggle button -->
              <button id=\"sidebar-toggler\" class=\"sidebar-toggle\">
                <span class=\"sr-only\">Toggle navigation</span>
              </button>
              <!-- search form -->
              <div class=\"search-form d-none d-lg-inline-block\">
                <div class=\"input-group\">
                  <button type=\"button\" name=\"search\" id=\"search-btn\" class=\"btn btn-flat\">
                    <i class=\"mdi mdi-magnify\"></i>
                  </button>
                  <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\"
                    autofocus autocomplete=\"off\" />
                </div>
                <div id=\"search-results-container\">
                  <ul id=\"search-results\"></ul>
                </div>
              </div>

              <div class=\"navbar-right \">
                <ul class=\"nav navbar-nav\">
                  <li class=\"dropdown notifications-menu custom-dropdown\">
                    <button class=\"dropdown-toggle notify-toggler custom-dropdown-toggler\">
                      <i class=\"mdi mdi-bell-outline\"></i>
                    </button>

                    <div class=\"card card-default dropdown-notify dropdown-menu-right mb-0\">
                      <div class=\"card-header card-header-border-bottom px-3\">
                        <h2>Notifications</h2>
                      </div>

                      <div class=\"card-body px-0 py-3\">
                        <ul class=\"nav nav-tabs nav-style-border p-0 justify-content-between\" id=\"myTab\" role=\"tablist\">
                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link active pb-3\" id=\"home2-tab\" data-toggle=\"tab\" href=\"#home2\" role=\"tab\" aria-controls=\"home2\" aria-selected=\"true\">All (11)</a>
                          </li>

                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link pb-3\" id=\"profile2-tab\" data-toggle=\"tab\" href=\"#profile2\" role=\"tab\" aria-controls=\"profile2\" aria-selected=\"false\">Msgs (6)</a>
                          </li>

                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link pb-3\" id=\"contact2-tab\" data-toggle=\"tab\" href=\"#contact2\" role=\"tab\" aria-controls=\"contact2\" aria-selected=\"false\">Others (5)</a>
                          </li>
                        </ul>

                        <div class=\"tab-content\" id=\"myTabContent3\">
                          <div class=\"tab-pane fade show active\" id=\"home2\" role=\"tabpanel\" aria-labelledby=\"home2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"{{ asset('Back/img/user/u2.jpg')}}\" alt=\"Image\">
                                    <span class=\"status away\"></span> 
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Aaren</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification media-active\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"{{ asset('Back/img/user/u1.jpg')}}\" alt=\"Image\">
                                    <span class=\"status active\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Abril</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-white\">
                                        <i class=\"mdi mdi-clock-outline\"></i> Just now...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u5.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Emma</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification event-active\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white\">
                                    <i class=\"mdi mdi-calendar-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">New event added</h4>
                                      <p class=\"last-msg font-size-14\">03/Jan/2020 (1pm - 2pm)</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 10 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white\">
                                    <i class=\"mdi mdi-chart-areaspline font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Sales report</h4>
                                      <p class=\"last-msg font-size-14\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white\">
                                    <i class=\"mdi mdi-account-multiple-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Add request</h4>
                                      <p class=\"last-msg font-size-14\">Add Dany Jones as your contact consequat nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim.</p>

                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-success\">Accept</button>
                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-secondary\">Delete</button>

                                      <span class=\"font-size-12 font-weight-medium text-secondary d-block\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 5 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white\">
                                    <i class=\"mdi mdi-server-network-off font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Server overloaded</h4>
                                      <p class=\"last-msg font-size-14\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white\">
                                    <i class=\"mdi mdi-playlist-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Task complete</h4>
                                      <p class=\"last-msg font-size-14\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 2 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                            </ul>
                          </div>

                          <div class=\"tab-pane fade\" id=\"profile2\" role=\"tabpanel\" aria-labelledby=\"profile2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u6.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">William</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u7.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Camble</h4>
                                      <p class=\"last-msg\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification media-active\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u1.jpg\" alt=\"Image\">
                                    <span class=\"status active\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Abril</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-white\">
                                        <i class=\"mdi mdi-clock-outline\"></i> Just now...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u2.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Aaren</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u5.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Emma</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                            </ul>
                          </div>

                          <div class=\"tab-pane fade\" id=\"contact2\" role=\"tabpanel\" aria-labelledby=\"contact2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification event-active\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white\">
                                    <i class=\"mdi mdi-calendar-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">New event added</h4>
                                      <p class=\"last-msg font-size-14\">03/Jan/2020 (1pm - 2pm)</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 10 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white\">
                                    <i class=\"mdi mdi-chart-areaspline font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Sales report</h4>
                                      <p class=\"last-msg font-size-14\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white\">
                                    <i class=\"mdi mdi-account-multiple-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Add request</h4>
                                      <p class=\"last-msg font-size-14\">Add Dany Jones as your contact consequat nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim.</p>

                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-success\">Accept</button>
                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-secondary\">Delete</button>

                                      <span class=\"font-size-12 font-weight-medium text-secondary d-block\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 5 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white\">
                                    <i class=\"mdi mdi-server-network-off font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Server overloaded</h4>
                                      <p class=\"last-msg font-size-14\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white\">
                                    <i class=\"mdi mdi-playlist-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Task complete</h4>
                                      <p class=\"last-msg font-size-14\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 2 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>

                    <ul class=\"dropdown-menu dropdown-menu-right d-none\">
                      <li class=\"dropdown-header\">You have 5 notifications</li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-plus\"></i> New user registered
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 10 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-remove\"></i> User deleted
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 07 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-chart-areaspline\"></i> Sales report is ready
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 12 PM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-supervisor\"></i> New client
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 10 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-server-network-off\"></i> Server overloaded
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 05 AM</span>
                        </a>
                      </li>
                      <li class=\"dropdown-footer\">
                        <a class=\"text-center\" href=\"#\"> View All </a>
                      </li>
                    </ul>
                  </li>
                  <li class=\"right-sidebar-in right-sidebar-2-menu\">
                    <i class=\"mdi mdi-settings mdi-spin\"></i>
                  </li>
                 
                    
                </ul>
              </div>
            </nav>
          </header>

          
          <!-- ====================================
          ——— CONTENT WRAPPER
          ===================================== -->
       {# templates/admin/user_edit.html.twig #}
<div class=\"container\">
    <h1>Ajouter un utilisateur</h1>
    {{ form_start(addUserForm,{'attr':{'novalidate':'novalidate'}}, {'attr': {'class': 'registration-form'}}) }}
        <div class=\"form-group\">
            {{ form_label(addUserForm.nom) }}
            {{ form_widget(addUserForm.nom, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(addUserForm.nom) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(addUserForm.prenom) }}
            {{ form_widget(addUserForm.prenom, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(addUserForm.prenom) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(addUserForm.email) }}
            {{ form_widget(addUserForm.email, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(addUserForm.email) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(addUserForm.type) }}
            {{ form_widget(addUserForm.type, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(addUserForm.type) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(addUserForm.age) }}
            {{ form_widget(addUserForm.age, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(addUserForm.age) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(addUserForm.numerotelephone) }}
            {{ form_widget(addUserForm.numerotelephone, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(addUserForm.numerotelephone) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(addUserForm.plainPassword) }}
            {{ form_widget(addUserForm.plainPassword, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(addUserForm.plainPassword) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(addUserForm.agreeTerms) }}
            {{ form_widget(addUserForm.agreeTerms) }}
            {{ form_errors(addUserForm.agreeTerms) }}
        </div>
        <div class=\"form-footer pt-4 pt-5 mt-4 border-top\">
\t\t\t\t\t\t<button type=\"submit\" class=\"btn btn-primary btn-default\">Submit</button>
\t\t\t\t\t\t<button type=\"submit\" class=\"btn btn-secondary btn-default\">Cancel</button>
\t\t\t\t\t</div>
    {{ form_end(addUserForm) }}
</div>
{% block javascripts %}
{% endblock %}



\t\t
    </div> <!-- End Content Wrapper -->
    
    
    <!-- Footer -->
    <footer class=\"footer mt-auto\">
      <div class=\"copyright bg-white\">
        <p>
          Copyright &copy; <span id=\"copy-year\"></span> a template by <a class=\"text-primary\" href=\"https://themefisher.com\" target=\"_blank\">Themefisher</a>.
        </p>
      </div>
      <script>
        var d = new Date();
        var year = d.getFullYear();
        document.getElementById(\"copy-year\").innerHTML = year;
      </script>
    </footer>

    </div> <!-- End Page Wrapper -->
  </div> <!-- End Wrapper -->
    <!-- <script type=\"module\">
      import 'https://cdn.jsdelivr.net/npm/@pwabuilder/pwaupdate';
      const el = document.createElement('pwa-update');
      document.body.appendChild(el);
    </script> -->
    <!-- Javascript -->
    <script src=\"{{ asset('Back/plugins/jquery/jquery.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/bootstrap/js/bootstrap.bundle.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/simplebar/simplebar.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/charts/Chart.min.js')}}\"></script>
    <script src=\"{{ asset('Back/js/chart.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/jvectormap/jquery-jvectormap-world-mill.js')}}\"></script>
    <script src=\"{{ asset('Back/js/vector-map.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/daterangepicker/moment.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/daterangepicker/daterangepicker.js')}}\"></script>
    <script src=\"{{ asset('Back/js/date-range.js')}}\"></script>
    <script src='\"{{ asset('Back/plugins/toastr/toastr.min.js')}}\"></script>
    <script src=\"assets/js/sleek.js\"></script>
  <link href=\"assets/options/optionswitch.css\" rel=\"stylesheet\">
<script src=\"assets/options/optionswitcher.js\"></script>
</body>
</html>

", "Back office/add_user.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\Back office\\add_user.html.twig");
    }
}
