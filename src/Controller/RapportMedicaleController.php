<?php

namespace App\Controller;

use App\Entity\DossierMedicale;
use App\Entity\RapportMedicale;
use App\Form\RapportMedicaleType;
use App\Repository\RapportMedicaleRepository;
use App\Repository\DossierMedicaleRepository;
use DateTime;
use Symfony\Component\String\Slugger\SluggerInterface;

use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\Validator\Constraints\Date;

class RapportMedicaleController extends AbstractController
{
    #[Route('/rapportMedicale', name: 'app_rapportMedicale')]
   public function index(): Response
    {
        return $this->render('base.html.twig', [
            'controller_name' => 'RapportMedicaleController',
        ]);
    }
    #[Route('/add_RapportMedicale/{id}', name: 'add_RapportMedicale' )]
    public function Add(Request $request, ManagerRegistry $doctrine, SluggerInterface $slugger, DossierMedicale $dossierMedicale): Response
    {
        $RapportMedicale = new RapportMedicale();
        $form = $this->createForm(RapportMedicaleType::class, $RapportMedicale);
        $form->add('Ajouter', SubmitType::class);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $RapportMedicale->setDossierMedicale($dossierMedicale);
            $RapportMedicale->setCreated(new DateTime());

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
    
            // Enregistre la rapportMedicale en base de données
            $em = $doctrine->getManager();
            $em->persist($RapportMedicale);
            $em->flush();
    
            return $this->redirectToRoute('show_dossier' , ['id'=>$dossierMedicale->getId()]);
        }
    
        return $this->render('rapportMedicale/frontadd.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/afficher_rapportMedicale', name: 'afficher_rapportMedicale')]
    public function AfficheRapportMedicale (RapportMedicaleRepository $repo ,PaginatorInterface $paginator ,Request $request     ): Response
    {
        //$repo=$this ->getDoctrine()->getRepository(RapportMedicale::class) ;
        $RapportMedicale=$repo->findAll() ;
        $pagination = $paginator->paginate(
            $RapportMedicale,
            $request->query->getInt('page', 1),
            3 // items per page
        );
        return $this->render('rapportMedicale/index.html.twig' , [
            'RapportMedicale' => $pagination ,
            'ajoutA' => $RapportMedicale
        ]) ;
    }
    #[Route('/afficher_rapportMedicaleAdmin', name: 'afficher_rapportMedicaleAdmin')]
    public function AfficheRapportMedicaleAdmin (RapportMedicaleRepository $repo ,PaginatorInterface $paginator ,Request $request     ): Response
    {
        //$repo=$this ->getDoctrine()->getRepository(RapportMedicale::class) ;
        $RapportMedicale=$repo->findAll() ;
        $pagination = $paginator->paginate(
            $RapportMedicale,
            $request->query->getInt('page', 1),
            3 // items per page
        );
        return $this->render('rapportMedicale/indexAdmin.html.twig' , [
            'RapportMedicale' => $pagination ,
            'ajoutA' => $RapportMedicale
        ]) ;
    }

    #[Route('/delete_adh/{id}', name: 'delete_adh')]
    public function Delete($id,RapportMedicaleRepository $repository , ManagerRegistry $doctrine) : Response {
        $RapportMedicale=$repository->find($id) ;
        $em=$doctrine->getManager() ;
        $em->remove($RapportMedicale);
        $em->flush();
        return $this->redirectToRoute("afficher_rapportMedicale") ;

    }
    #[Route('/update_adh/{id}', name: 'update_adh')]
    function update(RapportMedicaleRepository $repo,$id,Request $request , ManagerRegistry $doctrine){
        $RapportMedicale = $repo->find($id) ;
        $form=$this->createForm(RapportMedicaleType::class,$RapportMedicale) ;
        $form->add('update' , SubmitType::class) ;
        $form->handleRequest($request) ;
        if($form->isSubmitted()&& $form->isValid()){

            $RapportMedicale = $form->getData();
            $em=$doctrine->getManager() ;
            $em->flush();
            return $this ->redirectToRoute('afficher_rapportMedicale') ;
        }
        return $this->render('rapportMedicale/update.html.twig' , [
            'form' => $form->createView()
        ]) ;

    }
    #[Route('/afficher_rapportMedicale1/{id}', name: 'afficher_rapportMedicale1')]
    public function AfficheRapportMedicale1(RapportMedicaleRepository $rapportMedicaleRepo, DossierMedicaleRepository $dossierMedicaleRepo, int $id): Response
    {
        // Récupérer le dossierMedicale complet
        $dossierMedicale = $dossierMedicaleRepo->find($id);
    
        // Récupérer les rapportMedicales associés à ce dossierMedicale en utilisant la propriété "dossierMedicale"
        $rapportMedicales = $rapportMedicaleRepo->findBy(['dossierMedicale' => $dossierMedicale]);
    
        return $this->render('rapportMedicale/rapportMedicales_par_dossierMedicale.html.twig', [
            'rapportMedicales' => $rapportMedicales,
            'dossierMedicale' => $dossierMedicale // Passer l'objet DossierMedicale complet
        ]);
    }

    
 




   
}
