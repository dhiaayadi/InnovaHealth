<?php

namespace App\Controller;

use App\Entity\DossierMedicale;
use App\Entity\RapportMedicale;
use App\Form\DossierMedicaleType;
use App\Form\RapportMedicaleType;
use App\Repository\DossierMedicaleRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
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
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Writer\SvgWriter;
use Symfony\Component\HttpFoundation\JsonResponse;

class DossierMedicaleController extends AbstractController
{
    #[Route('/imprimer/{id}', name: 'imprimer_dossier')]
    public function imprimer(int $id, DossierMedicaleRepository $dr): Response
    {
        // Find the medical dossier
        $dossierMedicale = $dr->find($id);
        if (!$dossierMedicale) {
            throw $this->createNotFoundException('Dossier médical non trouvé');
        }

        // Render the HTML template
        $html = $this->renderView('dossierMedicale/pdf.html.twig', [
            'dossierMedicale' => $dossierMedicale,
        ]);

        // Configure Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // Load HTML and generate PDF
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Return the PDF as a response
        return new Response(
            $dompdf->output(),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="dossier_medicale.pdf"',
            ]
        );
    }

    #[Route('/depot/search', name: 'api_search', methods: ['GET'])]
    public function search(Request $request, DossierMedicaleRepository $repository): JsonResponse
    {
        $query = $request->query->get('search', '');

        if (!$query) {
            return $this->json([]);
        }

        $results = $repository->createQueryBuilder('d')
            ->where('d.GroupeSanguin LIKE :search OR d.allergies LIKE :search')
            ->setParameter('search', "%$query%")
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();

        // Convert entities to an array
        $data = array_map(fn($dossier) => [
            'id' => $dossier->getId(),
            'GroupeSanguin' => $dossier->getGroupeSanguin(),
            'allergies' => $dossier->getAllergies(),
        ], $results);

        return $this->json($data);
    }

    #[Route('/indexx', name: 'app_indexx')]
    public function indexx(): Response
    {
        return $this->render('client/index.html.twig');
    }

    #[Route('/show/{id}', name: 'show_dossier')]
    public function show(DossierMedicale $dossierMedicale): Response
    {
        $data = 'Blood type: ' . $dossierMedicale->getGroupeSanguin() . ' | created: ' . $dossierMedicale->getDatecreation()->format('Y-m-d H:i:s') . ' | with note: ' . $dossierMedicale->getNotes();

        $result = Builder::create()
            ->writer(new SvgWriter())
            ->data($data)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(new ErrorCorrectionLevelHigh())
            ->size(300)
            ->margin(10)
            ->build();

        // Generate a Data URI to include image data inline
        $dataUri = $result->getDataUri();

        return $this->render('dossierMedicale/show.html.twig', [
            'dossierMedicale' => $dossierMedicale,
            'qr' => $dataUri
        ]);
    }

    #[Route('/dossierMedicale', name: 'app_dossierMedicale')]
    public function index(): Response
    {
        return $this->render('admin.html.twig', [
            'controller_name' => 'DossierMedicaleController',
        ]);
    }

    #[Route('/add_dossierMedicale', name: 'add_dossierMedicale')]
    public function add(Request $request, ManagerRegistry $doctrine, SluggerInterface $slugger, SessionInterface $session): Response
    {
        $dossierMedicale = new DossierMedicale();
        $form = $this->createForm(DossierMedicaleType::class, $dossierMedicale);
        $form->add('Ajouter', SubmitType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $brochureFile = $form->get('image')->getData();
            if ($brochureFile) {
                $originalFilename = pathinfo($brochureFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $brochureFile->guessExtension();
                $brochureFile->move(
                    $this->getParameter('logos_directory'),
                    $newFilename
                );
                $dossierMedicale->setImage($newFilename);
            }

            $dossierMedicale->setDatecreation(new DateTime('now'));
            $em = $doctrine->getManager();
            $em->persist($dossierMedicale);
            $em->flush();

            $dossierMedicaleName = $dossierMedicale->getGroupeSanguin();
            $notificationMessage = "L'ajout a été effectué pour cet utilisateur, nom de la dossierMedicale: $dossierMedicaleName";

            return $this->redirectToRoute('afficher_dossierMedicale');
        }

        return $this->render('dossierMedicale/adddossierMedicale.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/afficher_dossierMedicale', name: 'afficher_dossierMedicale')]
    public function afficheDossierMedicale(DossierMedicaleRepository $repo, PaginatorInterface $paginator, Request $request): Response
    {
        $data = $repo->getStatisticsByBloodGroup();
        $labels = [];
        $values = [];

        foreach ($data as $row) {
            $labels[] = $row['groupeSanguin'];
            $values[] = $row['totalRapports'];
        }

        $searchTerm = $request->query->get('search');
        $dossierMedicale = $repo->searchByTypeOrNameOrComment($searchTerm);

        $pagination = $paginator->paginate(
            $dossierMedicale,
            $request->query->getInt('page', 1),
            2 // items per page
        );

        return $this->render('dossierMedicale/index.html.twig', [
            'DossierMedicale' => $pagination,
            'ajoutA' => $dossierMedicale,
            'labels' => json_encode($labels),
            'values' => json_encode($values),
        ]);
    }

    #[Route('/afficher_dossierMedicaleAdmin', name: 'afficher_dossierMedicaleAdmin')]
    public function afficheDossierMedicaleAdmin(DossierMedicaleRepository $repo, PaginatorInterface $paginator, Request $request): Response
    {
        $searchTerm = $request->query->get('search');
        $dossierMedicale = $repo->searchByTypeOrNameOrComment($searchTerm);

        $pagination = $paginator->paginate(
            $dossierMedicale,
            $request->query->getInt('page', 1),
            2 // items per page
        );

        return $this->render('dossierMedicale/listB.html.twig', [
            'DossierMedicale' => $pagination,
            'ajoutA' => $dossierMedicale
        ]);
    }

    #[Route('/delete_ab/dossier/{id}', name: 'delete_ab_dossier')]
    public function delete($id, DossierMedicaleRepository $repository, ManagerRegistry $doctrine): Response
    {
        $dossierMedicale = $repository->find($id);
        $em = $doctrine->getManager();
        $em->remove($dossierMedicale);
        $em->flush();
        return $this->redirectToRoute("afficher_dossierMedicale");
    }

    #[Route('/update_ab/dossier/{id}', name: 'update_ab_dossier')]
    public function update(Request $request, EntityManagerInterface $em, DossierMedicale $dossierMedicale, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(DossierMedicaleType::class, $dossierMedicale);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $brochureFile = $form->get('image')->getData();
            if ($brochureFile) {
                $originalFilename = pathinfo($brochureFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $brochureFile->guessExtension();
                $brochureFile->move(
                    $this->getParameter('logos_directory'),
                    $newFilename
                );
                $dossierMedicale->setImage($newFilename);
            }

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
        $rapportMedicale = new RapportMedicale();
        $form = $this->createForm(RapportMedicaleType::class, $rapportMedicale);
        $form->add('Ajouter', SubmitType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $rapportMedicale = $form->getData();
            $em = $doctrine->getManager();

            // Gestion du fichier joint
            $fichierJointFile = $form->get('fichierJoint')->getData();
            if ($fichierJointFile) {
                $originalFilename = pathinfo($fichierJointFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $fichierJointFile->guessExtension();

                $fichierJointFile->move(
                    $this->getParameter('logos_directory'),
                    $newFilename
                );

                $rapportMedicale->setFichierJoint($newFilename);
            }

            // Associer le rapportMedicale au dossierMedicale correspondant
            $dossierMedicale = $em->getRepository(DossierMedicale::class)->find($id);
            if (!$dossierMedicale) {
                throw $this->createNotFoundException('DossierMedicale non trouvé');
            }

            $rapportMedicale->setDossierMedicale($dossierMedicale);
            $em->persist($rapportMedicale);
            $em->flush();

            return $this->redirectToRoute('afficher_rapportMedicale1', ['id' => $id]);
        }

        return $this->render('rapportMedicale/frontadd.html.twig', [
            'form' => $form->createView(),
            'dossierMedicaleId' => $id
        ]);
    }
}