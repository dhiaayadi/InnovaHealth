package Test;

import javafx.application.Application;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.stage.Stage;

import java.io.IOException;

public class mainFX extends Application {
    @Override
    public void start(Stage stage) throws IOException {
        FXMLLoader FXMLLoader = null;
        Parent root = FXMLLoader.load(getClass().getResource("/gui/hello-view.fxml"));
        //Parent root = FXMLLoader.load(getClass().getResource("/tn/esprit/projetpi/listFormationFront.fxml"));
        stage.setTitle("InnovaHealth | 2025");
        stage.setScene(new Scene(root));
        stage.show();
    }

    public static void main(String[] args) {
        launch();
    }
}