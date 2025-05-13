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

/* Front office/login.html.twig */
class __TwigTemplate_45ca422fb2cfb459bfecbf72455a13b8 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Front office/login.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Front office/login.html.twig"));

        // line 1
        yield "a<!DOCTYPE html>
<html lang=\"en\">
<head>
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
<body id=\"top\">
<header>
    <div class=\"container\">
        <div class=\"row align-items-center\">
            <div class=\"col-lg-3\">
                
                    <img src=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/logo.png"), "html", null, true);
        yield "\" alt=\"Logo\" class=\"img-fluid\">
                </a>
            </div>
            <div class=\"col-lg-6 col-md-10 \">
                <div class=\"appoinment-wrap mt-5 mt-lg-0\">
                    <h2 class=\"mb-2 title-color\">Se connecter</h2>
                    <form method=\"post\" action=\"";
        // line 28
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login_page");
        yield "\">
                        <div class=\"form-group\">
                            <input type=\"text\" name=\"email\" class=\"form-control\" placeholder=\"Email\" required>
                        </div>
                        
                        <div class=\"form-group\">
                            <input type=\"password\" name=\"password\" class=\"form-control\" placeholder=\"Mot de passe\" required>
                        </div>
                        <button type=\"submit\" class=\"btn btn-main btn-round-full\">Connecter</button>
                    </form>
                    <p class=\"mt-3\">Vous n'avez pas un compte? <a href=\"";
        // line 38
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("register_page");
        yield "\">S'inscrire ici</a></p>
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
        // line 53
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
<script src=\"";
        // line 152
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery-3.3.1.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 153
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/popper.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 154
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 155
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/owl.carousel.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 156
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.magnific-popup.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 157
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.easing.1.3.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 158
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/isotope.pkgd.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 159
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/slicknav.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 160
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.nicescroll.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 161
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/main.js"), "html", null, true);
        yield "\"></script>
\t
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
        return "Front office/login.html.twig";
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
        return array (  267 => 161,  263 => 160,  259 => 159,  255 => 158,  251 => 157,  247 => 156,  243 => 155,  239 => 154,  235 => 153,  231 => 152,  129 => 53,  111 => 38,  98 => 28,  89 => 22,  77 => 13,  72 => 11,  68 => 10,  64 => 9,  60 => 8,  56 => 7,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("a<!DOCTYPE html>
<html lang=\"en\">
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
<body id=\"top\">
<header>
    <div class=\"container\">
        <div class=\"row align-items-center\">
            <div class=\"col-lg-3\">
                
                    <img src=\"{{ asset('Front/images/logo.png') }}\" alt=\"Logo\" class=\"img-fluid\">
                </a>
            </div>
            <div class=\"col-lg-6 col-md-10 \">
                <div class=\"appoinment-wrap mt-5 mt-lg-0\">
                    <h2 class=\"mb-2 title-color\">Se connecter</h2>
                    <form method=\"post\" action=\"{{ path('login_page') }}\">
                        <div class=\"form-group\">
                            <input type=\"text\" name=\"email\" class=\"form-control\" placeholder=\"Email\" required>
                        </div>
                        
                        <div class=\"form-group\">
                            <input type=\"password\" name=\"password\" class=\"form-control\" placeholder=\"Mot de passe\" required>
                        </div>
                        <button type=\"submit\" class=\"btn btn-main btn-round-full\">Connecter</button>
                    </form>
                    <p class=\"mt-3\">Vous n'avez pas un compte? <a href=\"{{ path('register_page') }}\">S'inscrire ici</a></p>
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
\t
</body>
</html>", "Front office/login.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\Front office\\login.html.twig");
    }
}
