// src/app/pages/dashboard/dashboard.component.ts

import { Component, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterLink } from '@angular/router';
import { DepositFormComponent } from '../../components/transaction/deposit-form/deposit-form.component';
import { TransactionListComponent } from '../../components/transaction/transaction-list/transaction-list.component';
import { WithdrawalFormComponent } from '../../components/transaction/withdrawal-form/withdrawal-form.component';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [
    CommonModule,
    DepositFormComponent, 
    WithdrawalFormComponent, 
    TransactionListComponent // <-- Import du nouveau composant
  ],
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.css']
})
export class DashboardComponent {
  
  private authService = inject(AuthService);

  user: any = null; // Stocke les données utilisateur
  showDepositModal: boolean = false;
  showWithdrawalModal: boolean = false;

  constructor() {
    // Récupérer les infos utilisateur (vous devrez implémenter un endpoint pour cela)
    // Pour l'instant, on suppose que les infos sont stockées localement après login.
    // Idéalement : utiliser un UserService qui appelle GET /api/user.
    this.loadUserInfo();
  }
  
  loadUserInfo(): void {
    // Une implémentation simple pour l'exemple
    this.authService.getCurrentUser().subscribe({
        next: (user) => this.user = user,
        error: (err) => console.error("Erreur chargement user", err)
    });
  }

  openDepositModal(): void { this.showDepositModal = true; }
  closeDepositModal(): void { 
    this.showDepositModal = false; 
    // Optionnel : Rafraîchir la liste après fermeture
  }

  openWithdrawalModal(): void { this.showWithdrawalModal = true; }
  closeWithdrawalModal(): void { 
    this.showWithdrawalModal = false; 
    // Optionnel : Rafraîchir la liste après fermeture
  }
  
  onLogout(): void {
      this.authService.logout().subscribe();
  }
}