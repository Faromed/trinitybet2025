import { Component, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterLink, Router } from '@angular/router';
import { ReactiveFormsModule, FormBuilder, Validators } from '@angular/forms';
import { AuthService } from '../../../services/auth.service';
import { switchMap } from 'rxjs/operators';

@Component({
  selector: 'app-login',
  standalone: true, // <-- Standalone
  imports: [CommonModule, RouterLink, ReactiveFormsModule],
  templateUrl: './login.component.html',
  styleUrls: ['./login.component.css']
})
export class LoginComponent {
  
  private fb = inject(FormBuilder);
  private authService = inject(AuthService);
  private router = inject(Router);

  loginForm = this.fb.group({
    xbet_id: ['', Validators.required],
    password: ['', Validators.required],
  });
  
  loading: boolean = false;
  errorMessage: string | null = null;

  constructor() {}

  onSubmit() {
    if (this.loginForm.invalid) return;

    this.loading = true;
    this.errorMessage = null;

    this.authService.login(this.loginForm.value).pipe(
      // Chaîner l'observable de connexion avec la récupération des données utilisateur
      switchMap(() => this.authService.getCurrentUser())
      
    ).subscribe({
      next: (user) => {
        this.loading = false;
        
        // Redirection en fonction du rôle récupéré
        if (user && user.role === 'admin') {
          this.router.navigate(['/admin']);
        } else {
          this.router.navigate(['/dashboard']);
        }
      },
      error: (err) => {
        this.loading = false;
        const message = err.error.message || (err.error.errors?.xbet_id ? err.error.errors.xbet_id[0] : 'ID ou mot de passe incorrect.');
        this.errorMessage = message;
      }
    });
  }
}