package service;

import entity.Admin;

import java.util.ArrayList;
import java.util.List;

public class AdminService {

    private List<Admin> admins;

    public AdminService() {
        this.admins = new ArrayList<>();
        // Compte admin par defaut
        this.admins.add(new Admin(1, "Administrateur", "admin@stagepro.com", "admin123"));
    }

    public Admin connecter(String email, String motDePasse) {
        for (Admin a : admins) {
            if (a.getEmail().equalsIgnoreCase(email) && a.verifierMotDePasse(motDePasse)) {
                return a;
            }
        }
        return null;
    }
}