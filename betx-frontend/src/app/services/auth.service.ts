// src/app/services/auth.service.ts

import { Injectable, inject } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { tap } from 'rxjs/operators';
import { Router } from '@angular/router';

const API_URL = '/api'; // Utilisera le proxy pour pointer vers Laravel

@Injectable({
  providedIn: 'root'
})
export class AuthService {

  private http = inject(HttpClient);
  private router = inject(Router);

  private tokenKey = 'auth_token';

  // --- Méthodes d'Authentification ---

  /**
   * Inscription de l'utilisateur
   */
  register(data: any): Observable<any> {
    return this.http.post(`${API_URL}/register`, data).pipe(
      tap((response: any) => {
        this.setToken(response.access_token);
      })
    );
  }

  /**
   * Connexion de l'utilisateur
   */
  login(data: any): Observable<any> {
    // data doit contenir xbet_id et password
    return this.http.post(`${API_URL}/login`, data).pipe(
      tap((response: any) => {
        this.setToken(response.access_token);
      })
    );
  }

  /**
   * Déconnexion de l'utilisateur
   */
  logout(): Observable<any> {
    // L'intercepteur ajoute le token automatiquement
    return this.http.post(`${API_URL}/logout`, {}).pipe(
      tap(() => {
        this.removeToken();
        this.router.navigate(['/login']);
      })
    );
  }

  // --- Nouvelle Méthode pour l'Utilisateur Actuel ---
  
  /**
   * Récupère les informations de l'utilisateur connecté depuis le backend Laravel (GET /api/user).
   * @returns Observable<any>
   */
  getCurrentUser(): Observable<any> {
    // La requête est automatiquement protégée par l'AuthInterceptor qui ajoute le Bearer token
    return this.http.get(`${API_URL}/user`);
  }

  // --- Gestion du Token ---

  private setToken(token: string): void {
    localStorage.setItem(this.tokenKey, token);
  }

  getToken(): string | null {
    return localStorage.getItem(this.tokenKey);
  }

  removeToken(): void {
    localStorage.removeItem(this.tokenKey);
  }

  isAuthenticated(): boolean {
    return !!this.getToken();
  }
}