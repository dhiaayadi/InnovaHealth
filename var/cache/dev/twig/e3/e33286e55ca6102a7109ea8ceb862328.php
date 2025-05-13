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

/* offre/index.html.twig */
class __TwigTemplate_be4b07f10e4406b013482eff18e36ed0 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/index.html.twig"));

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
    
    <title>Ecommerce - Sleek Admin Dashboard Template</title>
    
    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link href=\"back-office/plugins/simplebar/simplebar.css\" rel=\"stylesheet\" />
    <link href=\"back-office/plugins/nprogress/nprogress.css\" rel=\"stylesheet\" />
  
    <!-- No Extra plugin used -->
    <link href='back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css' rel='stylesheet'>
    <link href='back-office/plugins/daterangepicker/daterangepicker.css' rel='stylesheet'>
    
    
    <link href='back-office/plugins/toastr/toastr.min.css' rel='stylesheet'>
    
    
    
    
    
    

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"back-office/css/sleek.css\" />
  
    <!-- FAVICON -->
    <link href=\"back-office/img/favicon.png\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"back-office/plugins/nprogress/nprogress.js\"></script>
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

                <span class=\"brand-name text-truncate\">Sleek Dashboard</span>
              </a>
            </div>

            <!-- begin sidebar scrollbar -->
            <div class=\"\" data-simplebar style=\"height: 100%;\">
              <!-- sidebar menu -->
              <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                <li class=\"has-sub active expand\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#dashboard\"
                    aria-expanded=\"false\" aria-controls=\"dashboard\">
                    <i class=\"mdi mdi-view-dashboard-outline\"></i>
                    <span class=\"nav-text\">Dashboard</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse show\" id=\"dashboard\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"active\">
                        <a class=\"sidenav-item-link\" href=\"index.html\">
                          <span class=\"nav-text\">Ecommerce</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"analytics.html\">
                          <span class=\"nav-text\">Analytics</span>
                          <span class=\"badge badge-success\">new</span>
                        </a>
                      </li>
                    </div>
                  </ul>
                </li>

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#app\"
                    aria-expanded=\"false\" aria-controls=\"app\">
                    <i class=\"mdi mdi-pencil-box-multiple\"></i>
                    <span class=\"nav-text\">App</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse \" id=\"app\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"chat.html\">
                          <span class=\"nav-text\">Chat</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"contacts.html\">
                          <span class=\"nav-text\">Contacts</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"team.html\">
                          <span class=\"nav-text\">Team</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"calendar.html\">
                          <span class=\"nav-text\">Calendar</span>
                        </a>
                      </li>
                    </div>
                  </ul>
                </li>

                <!-- <li class=\"section-title\">
                  UI Elements
                </li> -->
                <li class=\"has-sub\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#offres\"
                    aria-expanded=\"false\" aria-controls=\"offres\">
                    <i class=\"mdi mdi-email-mark-as-unread\"></i>
                    <span class=\"nav-text\">Offres</span> <b class=\"caret\"></b>
                  </a>
                
                 <ul class=\"collapse\" id=\"offres\" data-parent=\"#sidebar-menu\">
    <div class=\"sub-menu\">
        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 186
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_ajouter");
        yield "\">
                <span class=\"nav-text\">Ajouter Offre</span>
            </a>
        </li>

        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 192
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_liste");
        yield "\">
                <span class=\"nav-text\">Liste des Offres</span>
            </a>
        </li>

        <!-- Nouveau bouton pour la liste des patients -->
        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 199
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_listes");
        yield "\">
                <span class=\"nav-text\">Liste des Patients</span>
            </a>
        </li>
        <li>
        <a class=\"sidenav-item-link\" href=\"";
        // line 204
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_statistiques");
        yield "\">
          <span class=\"nav-text\">Statistiques</span>
        </a>
      </li>
    </div>
</ul>
</li>
            
                <!-- <li class=\"section-title\">
                  Pages
                </li> -->

                  <ul class=\"collapse \" id=\"pages\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu \">
                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"user-profile.html\">
                          <span class=\"nav-text\">User Profile</span>
                        </a>
                      </li>

                      <li class=\"has-sub \">
                        <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#others\"
                          aria-expanded=\"false\" aria-controls=\"others\">
                          <span class=\"nav-text\">Others</span> <b class=\"caret\"></b>
                        </a>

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

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#documentation\"
                    aria-expanded=\"false\" aria-controls=\"documentation\">
                    <i class=\"mdi mdi-book-open-page-variant\"></i>
                    <span class=\"nav-text\">Documentation</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse \" id=\"documentation\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"section-title\">
                        Getting Started
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"introduction.html\">
                          <span class=\"nav-text\">Introduction</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"quick-start.html\">
                          <span class=\"nav-text\">Quick Start</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"customization.html\">
                          <span class=\"nav-text\">Customization</span>
                        </a>
                      </li>

                      <li class=\"section-title\">
                        Layouts
                      </li>

                      <li class=\"has-sub \">
                        <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#header-variations\" aria-expanded=\"false\" aria-controls=\"header-variations\">
                          <span class=\"nav-text\">Header Variations</span> <b class=\"caret\"></b>
                        </a>

                        <ul class=\"collapse \" id=\"header-variations\">
                          <div class=\"sub-menu\">
                            <li class=\"\">
                              <a href=\"header-fixed.html\">Header Fixed</a>
                            </li>

                            <li class=\"\">
                              <a href=\"header-static.html\">Header Static</a>
                            </li>

                            <li class=\"\">
                              <a href=\"header-light.html\">Header Light</a>
                            </li>

                            <li class=\"\">
                              <a href=\"header-dark.html\">Header Dark</a>
                            </li>
                          </div>
                        </ul>
                      </li>

                      <li class=\"has-sub \">
                        <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#sidebar-variations\" aria-expanded=\"false\" aria-controls=\"sidebar-variations\">
                          <span class=\"nav-text\">Sidebar Variations</span> <b class=\"caret\"></b>
                        </a>

                        <ul class=\"collapse \" id=\"sidebar-variations\">
                          <div class=\"sub-menu\">
                            <li class=\"\">
                              <a href=\"sidebar-fixed-default.html\">Sidebar Fixed Default</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-fixed-minified.html\">Sidebar Fixed Minified</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-fixed-offcanvas.html\">Sidebar Fixed Offcanvas</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-static-default.html\">Sidebar Static Default</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-static-minified.html\">Sidebar Static Minified</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-static-offcanvas.html\">Sidebar Static Offcanvas</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-with-footer.html\">Sidebar With Footer</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-without-footer.html\">Sidebar Without Footer</a>
                            </li>

                            <li class=\"\">
                              <a href=\"right-sidebar.html\">Right Sidebar</a>
                            </li>
                          </div>
                        </ul>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"rtl.html\">
                          <span class=\"nav-text\">RTL Direction</span>
                        </a>
                      </li>
                    </div>
                  </ul>
                </li>

                <!-- <li class=\"section-title\">
                  Documentation
                </li> -->
              </ul>
            </div>

            <div class=\"sidebar-footer\">
              <hr class=\"separator mb-0\" />
              <div class=\"sidebar-footer-content\">
                <h6 class=\"text-uppercase\">
                  Cpu Uses <span class=\"float-right\">40%</span>
                </h6>

                <div class=\"progress progress-xs\">
                  <div class=\"progress-bar active\" style=\"width: 40%;\" role=\"progressbar\"></div>
                </div>

                <h6 class=\"text-uppercase\">
                  Memory Uses <span class=\"float-right\">65%</span>
                </h6>

                <div class=\"progress progress-xs\">
                  <div class=\"progress-bar progress-bar-warning\" style=\"width: 65%;\" role=\"progressbar\"></div>
                </div>
              </div>
            </div>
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
              <!-- search Offre-->
              <div class=\"search-Offred-none d-lg-inline-block\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u2.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u1.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u5.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u6.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u7.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u1.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u2.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u5.jpg\" alt=\"Image\">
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
                  <!-- User Account -->
                  <li class=\"dropdown user-menu\">
                    <button href=\"#\" class=\"dropdown-toggle nav-link\" data-toggle=\"dropdown\">
                      <img src=\"back-office/img/user/user.png\" class=\"user-image\" alt=\"User Image\" />
                      <span class=\"d-none d-lg-inline-block\">Abdus Salam</span>
                    </button>
                    <ul class=\"dropdown-menu dropdown-menu-right\">
                      <!-- User image -->
                      <li class=\"dropdown-header\">
                        <img src=\"back-office/img/user/user.png\" class=\"img-circle\" alt=\"User Image\" />
                        <div class=\"d-inline-block\">
                          Abdus Salam <small class=\"pt-1\">iamabdus@gmail.com</small>
                        </div>
                      </li>

                      <li>
                        <a href=\"user-profile.html\">
                          <i class=\"mdi mdi-account\"></i> My Profile
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-email\"></i> Message
                        </a>
                      </li>
                      <li>
                        <a href=\"#\"> <i class=\"mdi mdi-diamond-stone\"></i> Projects </a>
                      </li>
                      <li class=\"right-sidebar-in\">
                        <a href=\"javascript:0\"> <i class=\"mdi mdi-settings\"></i> Setting </a>
                      </li>

                      <li class=\"dropdown-footer\">
                        <a href=\"index.html\"> <i class=\"mdi mdi-logout\"></i> Log Out </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </div>
            </nav>
          </header>

          
          <!-- ====================================
          ——— CONTENT WRAPPER
          ===================================== -->
          <div class=\"content-wrapper\">
            <div class=\"content\">

    <!-- <script type=\"module\">
      import 'https://cdn.jsdelivr.net/npm/@pwabuilder/pwaupdate';

      const el = document.createElement('pwa-update');
      document.body.appendChild(el);
    </script> -->

    <!-- Javascript -->
    <script src=\"back-office/plugins/jquery/jquery.min.js\"></script>
    <script src=\"back-office/plugins/bootstrap/js/bootstrap.bundle.min.js\"></script>
    <script src=\"back-office/plugins/simplebar/simplebar.min.js\"></script>
 
    <script src='back-office/plugins/charts/Chart.min.js'></script>
    <script src='back-office/js/chart.js'></script>

    
    

    <script src='back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js'></script>
    <script src='back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js'></script>
    <script src='back-office/js/vector-map.js'></script>

    <script src='back-office/plugins/daterangepicker/moment.min.js'></script>
    <script src='back-office/plugins/daterangepicker/daterangepicker.js'></script>
    <script src='back-office/js/date-range.js'></script>

    

    
    
    
    

    <script src='back-office/plugins/toastr/toastr.min.js'></script>

    

    
    
    

    
    

    

    <script src=\"back-office/js/sleek.js\"></script>
  <link href=\"back-office/options/optionswitch.css\" rel=\"stylesheet\">
<script src=\"back-office/options/optionswitcher.js\"></script>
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
        return "offre/index.html.twig";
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
        return array (  265 => 204,  257 => 199,  247 => 192,  238 => 186,  139 => 90,  48 => 1,);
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
    
    <title>Ecommerce - Sleek Admin Dashboard Template</title>
    
    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link href=\"back-office/plugins/simplebar/simplebar.css\" rel=\"stylesheet\" />
    <link href=\"back-office/plugins/nprogress/nprogress.css\" rel=\"stylesheet\" />
  
    <!-- No Extra plugin used -->
    <link href='back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css' rel='stylesheet'>
    <link href='back-office/plugins/daterangepicker/daterangepicker.css' rel='stylesheet'>
    
    
    <link href='back-office/plugins/toastr/toastr.min.css' rel='stylesheet'>
    
    
    
    
    
    

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"back-office/css/sleek.css\" />
  
    <!-- FAVICON -->
    <link href=\"back-office/img/favicon.png\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"back-office/plugins/nprogress/nprogress.js\"></script>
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

                <span class=\"brand-name text-truncate\">Sleek Dashboard</span>
              </a>
            </div>

            <!-- begin sidebar scrollbar -->
            <div class=\"\" data-simplebar style=\"height: 100%;\">
              <!-- sidebar menu -->
              <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                <li class=\"has-sub active expand\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#dashboard\"
                    aria-expanded=\"false\" aria-controls=\"dashboard\">
                    <i class=\"mdi mdi-view-dashboard-outline\"></i>
                    <span class=\"nav-text\">Dashboard</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse show\" id=\"dashboard\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"active\">
                        <a class=\"sidenav-item-link\" href=\"index.html\">
                          <span class=\"nav-text\">Ecommerce</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"analytics.html\">
                          <span class=\"nav-text\">Analytics</span>
                          <span class=\"badge badge-success\">new</span>
                        </a>
                      </li>
                    </div>
                  </ul>
                </li>

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#app\"
                    aria-expanded=\"false\" aria-controls=\"app\">
                    <i class=\"mdi mdi-pencil-box-multiple\"></i>
                    <span class=\"nav-text\">App</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse \" id=\"app\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"chat.html\">
                          <span class=\"nav-text\">Chat</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"contacts.html\">
                          <span class=\"nav-text\">Contacts</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"team.html\">
                          <span class=\"nav-text\">Team</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"calendar.html\">
                          <span class=\"nav-text\">Calendar</span>
                        </a>
                      </li>
                    </div>
                  </ul>
                </li>

                <!-- <li class=\"section-title\">
                  UI Elements
                </li> -->
                <li class=\"has-sub\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#offres\"
                    aria-expanded=\"false\" aria-controls=\"offres\">
                    <i class=\"mdi mdi-email-mark-as-unread\"></i>
                    <span class=\"nav-text\">Offres</span> <b class=\"caret\"></b>
                  </a>
                
                 <ul class=\"collapse\" id=\"offres\" data-parent=\"#sidebar-menu\">
    <div class=\"sub-menu\">
        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_ajouter') }}\">
                <span class=\"nav-text\">Ajouter Offre</span>
            </a>
        </li>

        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_liste') }}\">
                <span class=\"nav-text\">Liste des Offres</span>
            </a>
        </li>

        <!-- Nouveau bouton pour la liste des patients -->
        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_listes') }}\">
                <span class=\"nav-text\">Liste des Patients</span>
            </a>
        </li>
        <li>
        <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_statistiques') }}\">
          <span class=\"nav-text\">Statistiques</span>
        </a>
      </li>
    </div>
</ul>
</li>
            
                <!-- <li class=\"section-title\">
                  Pages
                </li> -->

                  <ul class=\"collapse \" id=\"pages\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu \">
                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"user-profile.html\">
                          <span class=\"nav-text\">User Profile</span>
                        </a>
                      </li>

                      <li class=\"has-sub \">
                        <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#others\"
                          aria-expanded=\"false\" aria-controls=\"others\">
                          <span class=\"nav-text\">Others</span> <b class=\"caret\"></b>
                        </a>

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

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#documentation\"
                    aria-expanded=\"false\" aria-controls=\"documentation\">
                    <i class=\"mdi mdi-book-open-page-variant\"></i>
                    <span class=\"nav-text\">Documentation</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse \" id=\"documentation\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"section-title\">
                        Getting Started
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"introduction.html\">
                          <span class=\"nav-text\">Introduction</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"quick-start.html\">
                          <span class=\"nav-text\">Quick Start</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"customization.html\">
                          <span class=\"nav-text\">Customization</span>
                        </a>
                      </li>

                      <li class=\"section-title\">
                        Layouts
                      </li>

                      <li class=\"has-sub \">
                        <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#header-variations\" aria-expanded=\"false\" aria-controls=\"header-variations\">
                          <span class=\"nav-text\">Header Variations</span> <b class=\"caret\"></b>
                        </a>

                        <ul class=\"collapse \" id=\"header-variations\">
                          <div class=\"sub-menu\">
                            <li class=\"\">
                              <a href=\"header-fixed.html\">Header Fixed</a>
                            </li>

                            <li class=\"\">
                              <a href=\"header-static.html\">Header Static</a>
                            </li>

                            <li class=\"\">
                              <a href=\"header-light.html\">Header Light</a>
                            </li>

                            <li class=\"\">
                              <a href=\"header-dark.html\">Header Dark</a>
                            </li>
                          </div>
                        </ul>
                      </li>

                      <li class=\"has-sub \">
                        <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#sidebar-variations\" aria-expanded=\"false\" aria-controls=\"sidebar-variations\">
                          <span class=\"nav-text\">Sidebar Variations</span> <b class=\"caret\"></b>
                        </a>

                        <ul class=\"collapse \" id=\"sidebar-variations\">
                          <div class=\"sub-menu\">
                            <li class=\"\">
                              <a href=\"sidebar-fixed-default.html\">Sidebar Fixed Default</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-fixed-minified.html\">Sidebar Fixed Minified</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-fixed-offcanvas.html\">Sidebar Fixed Offcanvas</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-static-default.html\">Sidebar Static Default</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-static-minified.html\">Sidebar Static Minified</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-static-offcanvas.html\">Sidebar Static Offcanvas</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-with-footer.html\">Sidebar With Footer</a>
                            </li>

                            <li class=\"\">
                              <a href=\"sidebar-without-footer.html\">Sidebar Without Footer</a>
                            </li>

                            <li class=\"\">
                              <a href=\"right-sidebar.html\">Right Sidebar</a>
                            </li>
                          </div>
                        </ul>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"rtl.html\">
                          <span class=\"nav-text\">RTL Direction</span>
                        </a>
                      </li>
                    </div>
                  </ul>
                </li>

                <!-- <li class=\"section-title\">
                  Documentation
                </li> -->
              </ul>
            </div>

            <div class=\"sidebar-footer\">
              <hr class=\"separator mb-0\" />
              <div class=\"sidebar-footer-content\">
                <h6 class=\"text-uppercase\">
                  Cpu Uses <span class=\"float-right\">40%</span>
                </h6>

                <div class=\"progress progress-xs\">
                  <div class=\"progress-bar active\" style=\"width: 40%;\" role=\"progressbar\"></div>
                </div>

                <h6 class=\"text-uppercase\">
                  Memory Uses <span class=\"float-right\">65%</span>
                </h6>

                <div class=\"progress progress-xs\">
                  <div class=\"progress-bar progress-bar-warning\" style=\"width: 65%;\" role=\"progressbar\"></div>
                </div>
              </div>
            </div>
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
              <!-- search Offre-->
              <div class=\"search-Offred-none d-lg-inline-block\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u2.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u1.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u5.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u6.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u7.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u1.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u2.jpg\" alt=\"Image\">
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
                                    <img class=\"rounded-circle\" src=\"back-office/img/user/u5.jpg\" alt=\"Image\">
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
                  <!-- User Account -->
                  <li class=\"dropdown user-menu\">
                    <button href=\"#\" class=\"dropdown-toggle nav-link\" data-toggle=\"dropdown\">
                      <img src=\"back-office/img/user/user.png\" class=\"user-image\" alt=\"User Image\" />
                      <span class=\"d-none d-lg-inline-block\">Abdus Salam</span>
                    </button>
                    <ul class=\"dropdown-menu dropdown-menu-right\">
                      <!-- User image -->
                      <li class=\"dropdown-header\">
                        <img src=\"back-office/img/user/user.png\" class=\"img-circle\" alt=\"User Image\" />
                        <div class=\"d-inline-block\">
                          Abdus Salam <small class=\"pt-1\">iamabdus@gmail.com</small>
                        </div>
                      </li>

                      <li>
                        <a href=\"user-profile.html\">
                          <i class=\"mdi mdi-account\"></i> My Profile
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-email\"></i> Message
                        </a>
                      </li>
                      <li>
                        <a href=\"#\"> <i class=\"mdi mdi-diamond-stone\"></i> Projects </a>
                      </li>
                      <li class=\"right-sidebar-in\">
                        <a href=\"javascript:0\"> <i class=\"mdi mdi-settings\"></i> Setting </a>
                      </li>

                      <li class=\"dropdown-footer\">
                        <a href=\"index.html\"> <i class=\"mdi mdi-logout\"></i> Log Out </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </div>
            </nav>
          </header>

          
          <!-- ====================================
          ——— CONTENT WRAPPER
          ===================================== -->
          <div class=\"content-wrapper\">
            <div class=\"content\">

    <!-- <script type=\"module\">
      import 'https://cdn.jsdelivr.net/npm/@pwabuilder/pwaupdate';

      const el = document.createElement('pwa-update');
      document.body.appendChild(el);
    </script> -->

    <!-- Javascript -->
    <script src=\"back-office/plugins/jquery/jquery.min.js\"></script>
    <script src=\"back-office/plugins/bootstrap/js/bootstrap.bundle.min.js\"></script>
    <script src=\"back-office/plugins/simplebar/simplebar.min.js\"></script>
 
    <script src='back-office/plugins/charts/Chart.min.js'></script>
    <script src='back-office/js/chart.js'></script>

    
    

    <script src='back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js'></script>
    <script src='back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js'></script>
    <script src='back-office/js/vector-map.js'></script>

    <script src='back-office/plugins/daterangepicker/moment.min.js'></script>
    <script src='back-office/plugins/daterangepicker/daterangepicker.js'></script>
    <script src='back-office/js/date-range.js'></script>

    

    
    
    
    

    <script src='back-office/plugins/toastr/toastr.min.js'></script>

    

    
    
    

    
    

    

    <script src=\"back-office/js/sleek.js\"></script>
  <link href=\"back-office/options/optionswitch.css\" rel=\"stylesheet\">
<script src=\"back-office/options/optionswitcher.js\"></script>
</body>
</html>

", "offre/index.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\offre\\index.html.twig");
    }
}
