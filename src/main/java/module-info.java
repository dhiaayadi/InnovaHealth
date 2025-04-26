module tn.esprit.projetpi {
    requires javafx.controls;
    requires javafx.fxml;
    requires java.sql;
    requires java.desktop;
    requires java.management;


    opens controller to javafx.fxml;
    exports controller;
    exports Test;
    opens Test to javafx.fxml;
}