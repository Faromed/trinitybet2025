import { Component, inject, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { Router } from '@angular/router';import { AuthService } from '../../../services/auth.service';
import { AdminTransactionListComponent } from '../../../components/admin/admin-transaction-list/admin-transaction-list.component';

@Component({
  selector: 'app-admin-dashboard',
  standalone: true,
  imports: [CommonModule, AdminTransactionListComponent], // Importe le composant de gestion des transactions (à créer)
  templateUrl: './admin-dashboard.component.html',
  styleUrls: ['./admin-dashboard.component.css']
})
export class AdminDashboardComponent implements OnInit {

  private authService = inject(AuthService);
  private router = inject(Router);
  
  adminUser: any = null;

  ngOnInit(): void {
    // Récupérer les infos admin (fait par le guard, mais on peut les recharger si besoin)
    this.authService.getCurrentUser().subscribe(user => {
        this.adminUser = user;
    });
  }

  onLogout(): void {
    this.authService.logout().subscribe();
  }
}