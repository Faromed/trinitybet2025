// src/app/components/auth/register/register.component.ts

import { Component, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterLink, Router } from '@angular/router';
import { ReactiveFormsModule, FormBuilder, Validators } from '@angular/forms';
import { AuthService } from '../../../services/auth.service';

@Component({
  selector: 'app-register',
  standalone: true, // <-- Standalone
  imports: [CommonModule, RouterLink, ReactiveFormsModule],
  templateUrl: './register.component.html',
  styleUrls: ['./register.component.css']
})
export class RegisterComponent {
  
  private fb = inject(FormBuilder);
  private authService = inject(AuthService);
  private router = inject(Router);

  registerForm = this.fb.group({
    firstname: ['', Validators.required],
    lastname: ['', Validators.required],
    phone_number: ['', Validators.required],
    email: ['', [Validators.required, Validators.email]],
    xbet_id: ['', Validators.required], // L'identifiant 1Xbet unique
    password: ['', [Validators.required, Validators.minLength(8)]],
    password_confirmation: ['', Validators.required],
  });
  
  loading: boolean = false;
  errorMessage: string | null = null;

  constructor() {}
  
  // Implémenter la validation du mot de passe si besoin (pour l'exemple, le backend s'en charge)

  onSubmit() {
    if (this.registerForm.invalid) {
      this.errorMessage = "Veuillez remplir correctement tous les champs.";
      return;
    }

    this.loading = true;
    this.errorMessage = null;

    this.authService.register(this.registerForm.value).subscribe({
      next: (response) => {
        this.loading = false;
        // Inscription réussie -> Redirection vers le tableau de bord
        this.router.navigate(['/dashboard']); 
      },
      error: (err) => {
        this.loading = false;
        // Gérer les erreurs de validation (ex: email/xbet_id déjà utilisé)
        const errorDetail = err.error.message || (err.error.errors ? Object.values(err.error.errors).flat().join(' ') : 'Erreur inconnue.');
        this.errorMessage = `Échec de l'inscription : ${errorDetail}`;
      }
    });
  }
}