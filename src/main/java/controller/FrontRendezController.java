package controller;

import entite.Service;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Pagination;
import javafx.scene.layout.HBox;
import javafx.scene.layout.StackPane;
import javafx.stage.Stage;
import service.ServiceService;

import java.io.IOException;
import java.util.List;

public class FrontRendezController {

    @FXML
    private Pagination pag;

    private List<Service> services;
    private static final int ITEMS_PER_PAGE = 3;

    @FXML
    private void initialize() {
        ServiceService serviceService = new ServiceService();
        services = serviceService.readAll();

        int pageCount = (int) Math.ceil((double) services.size() / ITEMS_PER_PAGE);
        pag.setPageCount(Math.max(pageCount, 1));
        pag.setPageFactory(this::createPage);
    }

    private StackPane createPage(int pageIndex) {
        StackPane rootPane = new StackPane();
        HBox hBox = new HBox(20); // 20px spacing
        hBox.setStyle("-fx-alignment: center;");

        int start = pageIndex * ITEMS_PER_PAGE;
        int end = Math.min(start + ITEMS_PER_PAGE, services.size());

        for (int i = start; i < end; i++) {
            try {
                FXMLLoader loader = new FXMLLoader(getClass().getResource("/card.fxml"));
                Parent card = loader.load();
                CardController controller = loader.getController();
                controller.setData(services.get(i));
                hBox.getChildren().add(card);
            } catch (IOException e) {
                e.printStackTrace();
            }
        }

        rootPane.getChildren().add(hBox);
        return rootPane;
    }

    // Navigation boutons (à connecter si besoin)
    @FXML private void goHome() {
        navigateTo("/home.fxml");
    }

    @FXML private void handleRendezVous() {
        navigateTo("/FormRendezVous.fxml");
    }

    @FXML private void handleOffres() {
        System.out.println("➡️ Redirection vers Offres");
    }

    @FXML private void handleSuivi() {
        System.out.println("➡️ Redirection vers Suivi");
    }

    @FXML private void handleBlog() {
        System.out.println("➡️ Redirection vers Blog");
    }

    @FXML private void handleContact() {
        System.out.println("➡️ Redirection vers Contact");
    }

    private void navigateTo(String fxmlPath) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource(fxmlPath));
            Parent root = loader.load();
            Stage stage = (Stage) pag.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }
}
