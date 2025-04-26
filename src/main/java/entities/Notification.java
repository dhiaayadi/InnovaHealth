package entities;

import java.time.LocalDateTime;

public class Notification {
    private int id;
    private String message;
    private LocalDateTime date;
    private boolean is_read;

    // Constructeurs
    public Notification() {
        this.date = LocalDateTime.now();
        this.is_read = false;
    }

    public Notification(String message) {
        this.message = message;
        this.date = LocalDateTime.now();
        this.is_read = false;
    }

    // Getters et Setters
    public int getId() { return id; }
    public void setId(int id) { this.id = id; }

    public String getMessage() { return message; }
    public void setMessage(String message) { this.message = message; }

    public LocalDateTime getDate() { return date; }
    public void setDate(LocalDateTime date) { this.date = date; }

    public boolean isRead() { return is_read; }
    public void setRead(boolean read) { is_read = read; }

    // Pour compatibilité avec ton contrôleur
    public void setContenu(String contenu) {
        this.message = contenu;
    }

    @Override
    public String toString() {
        return message; // Pour afficher directement le message
    }
}
