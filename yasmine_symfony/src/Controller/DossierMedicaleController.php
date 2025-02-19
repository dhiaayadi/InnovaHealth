<?php

namespace App\Controller;

use App\Entity\DossierMedicale;
use App\Entity\RapportMedicale;
use App\Form\DossierMedicaleType;
use App\Form\RapportMedicaleType;
use App\Repository\DossierMedicaleRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

use Dompdf\Dompdf;
use Dompdf\Options;

class DossierMedicaleController extends AbstractController
{


    #[Route('app_front', name: 'app_front')]
    public function indexfronte(): Response
    {
        return $this->render('base.html.twig', [
            'controller_name' => 'DossierMedicaleController',
        ]);
    }
    #[Route('/indexx', name: 'app_indexx')]
    public function indexx(): Response
    {

        return $this->render('client/index.html.twig');
    }
    #[Route('/dossierMedicale', name: 'app_dossierMedicale')]
    public function index(): Response
    {
        return $this->render('admin.html.twig', [
            'controller_name' => 'DossierMedicaleController',
        ]);
    }
    #[Route('/add_dossierMedicale', name: 'add_dossierMedicale')]

    public function Add(Request  $request , ManagerRegistry $doctrine ,SluggerInterface $slugger, SessionInterface $session) : Response {

        $DossierMedicale =  new DossierMedicale() ;
        $form =  $this->createForm(DossierMedicaleType::class,$DossierMedicale) ;
        $form->handleRequest($request) ;


         // Les lignes de censure
   


        if($form->isSubmitted()&& $form->isValid()){
            if ($dossierMedicale->getDatecreation() === null) {
                $dossierMedicale->setDatecreation(new \DateTime());
            }

            $brochureFile = $form->get('image')->getData();
            //$file =$DossierMedicale->getImage();
            $originalFilename = pathinfo($brochureFile->getClientOriginalName(), PATHINFO_FILENAME);
            //$uploads_directory = $this->getParameter('upload_directory');
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$brochureFile->guessExtension();
            //$fileName = md5(uniqid()).'.'.$file->guessExtension();
            $brochureFile->move(
                $this->getParameter('upload_directory'),
                $newFilename
            );
            $DossierMedicale->setImage(($newFilename));


              // Censure du contenu du rapportMedicale
            $em= $doctrine->getManager() ;
            $em->persist($DossierMedicale);
            $em->flush();
            $dossierMedicaleName = $DossierMedicale->getGroupeSanguin();

        // Créer le message de notification
        $notificationMessage = "L'ajout a été effectué pour cet utilisateur, nom de la dossierMedicale : $dossierMedicaleName";

        

            return $this ->redirectToRoute('add_dossierMedicale') ;
        }
        return $this->render('dossierMedicale/adddossierMedicale.html.twig' , [
            'form' => $form->createView()
        ]) ;
    }

    #[Route('/afficher_dossierMedicale', name: 'afficher_dossierMedicale')]
   
public function AfficheDossierMedicale(DossierMedicaleRepository $repo, PaginatorInterface $paginator, Request $request): Response
{
    $searchTerm = $request->query->get('search');
    $dossierMedicale = $repo->searchByTypeOrNameOrComment($searchTerm);

    $pagination = $paginator->paginate(
        $dossierMedicale,
        $request->query->getInt('page', 1),
        2    // items per page
    );

    return $this->render('dossierMedicale/index.html.twig', [
        'DossierMedicale' => $pagination,
        'ajoutA' => $dossierMedicale
    ]);
}
#[Route('/afficher_dossierMedicaleAdmin', name: 'afficher_dossierMedicaleAdmin')]
   
public function AfficheDossierMedicaleAdmin(DossierMedicaleRepository $repo, PaginatorInterface $paginator, Request $request): Response
{
    $searchTerm = $request->query->get('search');
    $dossierMedicale = $repo->searchByTypeOrNameOrComment($searchTerm);

    $pagination = $paginator->paginate(
        $dossierMedicale,
        $request->query->getInt('page', 1),
        2    // items per page
    );

    return $this->render('dossierMedicale/listB.html.twig', [
        'DossierMedicale' => $pagination,
        'ajoutA' => $dossierMedicale
    ]);
}

    #[Route('/delete_ab/{id}', name: 'delete_ab')]
    public function Delete($id,DossierMedicaleRepository $repository , ManagerRegistry $doctrine) : Response {
        $DossierMedicale=$repository->find($id) ;
        $em=$doctrine->getManager() ;
        $em->remove($DossierMedicale);
        $em->flush();
        return $this->redirectToRoute("afficher_dossierMedicaleAdmin") ;

    }
    #[Route('/update_ab/{id}', name: 'update_ab')]
    function update(DossierMedicaleRepository $repo, $id, Request $request, ManagerRegistry $doctrine, SluggerInterface $slugger): Response
    {
        $DossierMedicale = $repo->find($id);
        $form = $this->createForm(DossierMedicaleType::class, $DossierMedicale);
        $form->add('update', SubmitType::class);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $brochureFile = $form->get('image')->getData();
            $originalFilename = pathinfo($brochureFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$brochureFile->guessExtension();
            $brochureFile->move(
                $this->getParameter('upload_directory'),
                $newFilename
            );
            $DossierMedicale->setImage($newFilename);
    
            $em = $doctrine->getManager();
            $em->flush();
    
            return $this->redirectToRoute('afficher_dossierMedicale');
        }
    
        return $this->render('dossierMedicale/updatedossierMedicale.html.twig', [
            'form' => $form->createView()
        ]);
    }

  
    
    #[Route('/add_rapport/{id}', name: 'add_rapport')]
public function sendMessage(Request $request, ManagerRegistry $doctrine, int $id, SluggerInterface $slugger): Response
{
    $RapportMedicale = new RapportMedicale();
    $form = $this->createForm(RapportMedicaleType::class, $RapportMedicale);
    $form->add('Ajouter', SubmitType::class);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $RapportMedicale = $form->getData();
        $em = $doctrine->getManager();
         // Gestion du fichier joint
         $fichierJointFile = $form->get('fichierJoint')->getData();
         if ($fichierJointFile) {
             $originalFilename = pathinfo($fichierJointFile->getClientOriginalName(), PATHINFO_FILENAME);
             $safeFilename = $slugger->slug($originalFilename);
             $newFilename = $safeFilename . '-' . uniqid() . '.' . $fichierJointFile->guessExtension();
 
             // Déplace le fichier dans le dossier de téléversement
             $fichierJointFile->move(
                 $this->getParameter('upload_directory'), // Configurez ce paramètre dans services.yaml
                 $newFilename
             );
 
             // Enregistre le nom du fichier dans l'entité
             $RapportMedicale->setFichierJoint($newFilename);
         }
 
        // Associer le rapportMedicale au dossierMedicale correspondant
        $dossierMedicale = $em->getRepository(DossierMedicale::class)->find($id);
        if (!$dossierMedicale) {
            throw $this->createNotFoundException('DossierMedicale non trouvé');
        }

        $RapportMedicale->setDossierMedicale($dossierMedicale);
        $em->persist($RapportMedicale);
        $em->flush();

        // Rediriger vers la page d'affichage des rapportMedicales de ce dossierMedicale
        return $this->redirectToRoute('afficher_rapportMedicale1', ['id' => $id]);
    }

    return $this->render('rapportMedicale/frontadd.html.twig', [
        'form' => $form->createView(),
        'dossierMedicaleId' => $id
    ]);
}

 

}


?>                                                  