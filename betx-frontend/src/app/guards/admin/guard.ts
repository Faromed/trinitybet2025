// src/app/guards/admin.guard.ts

import { inject } from '@angular/core';
import { CanActivateFn, Router } from '@angular/router';
import { map, catchError, of } from 'rxjs';
import { AuthService } from '../../services/auth.service';

/**
 * Garde d'authentification pour les routes Administrateur.
 * Vérifie si l'utilisateur est connecté ET s'il a le rôle d'administrateur.
 */
export const adminGuard: CanActivateFn = (route, state) => {
  
  const authService = inject(AuthService);
  const router = inject(Router);

  // 1. Vérifier si un token existe (si l'utilisateur est loggé)
  if (!authService.isAuthenticated()) {
    // Si pas loggé, rediriger vers la page de connexion
    return router.createUrlTree(['/login']);
  }

  // 2. Si loggé, vérifier son rôle via l'API /api/user
  return authService.getCurrentUser().pipe(
    map(user => {
      if (user && user.role === 'admin') {
        // L'utilisateur est un admin, accès autorisé
        return true;
      } else {
        // L'utilisateur est loggé mais n'est pas admin, rediriger vers le dashboard normal
        alert("Accès refusé. Vous n'êtes pas administrateur.");
        return router.createUrlTree(['/dashboard']);
      }
    }),
    catchError(() => {
      // Erreur de chargement des données utilisateur, forcer la déconnexion et rediriger
      authService.removeToken();
      return of(router.createUrlTree(['/login']));
    })
  );
};