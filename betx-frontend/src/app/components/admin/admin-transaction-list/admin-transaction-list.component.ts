import { Component, OnInit, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { AdminService } from '../../../services/admin/admin.service';

@Component({
  selector: 'app-admin-transaction-list',
  standalone: true,
  imports: [CommonModule],
  templateUrl: './admin-transaction-list.component.html',
  styleUrls: ['./admin-transaction-list.component.css']
})
export class AdminTransactionListComponent implements OnInit {
approveTransaction(arg0: any) {
throw new Error('Method not implemented.');
}
openRejectModal(arg0: any) {
throw new Error('Method not implemented.');
}
  
  private adminService = inject(AdminService);

  pendingTransactions: any[] = [];
  loading: boolean = true;
  errorMessage: string | null = null;
  
  ngOnInit(): void {
    this.loadPendingTransactions();
  }

  loadPendingTransactions(): void {
    this.loading = true;
    this.errorMessage = null;
    this.adminService.getPendingTransactions().subscribe({
      next: (data) => {
        this.pendingTransactions = data;
        this.loading = false;
        // this.errorMessage = null;
      },
      error: (err) => {
        this.loading = false;
        this.pendingTransactions = [];
        this.errorMessage = "Impossible de charger les transactions en attente.";
        console.error(err);
      }
    });
  }

  /**
   * Gère l'approbation d'une transaction.
   */
  onApprove(transaction: any): void {
    if (confirm(`Confirmer l'approbation de la transaction #${transaction.id} (${transaction.amount} XOF)?`)) {
      this.adminService.approveTransaction(transaction.id).subscribe({
        next: () => {
          alert('Transaction approuvée !');
          this.loadPendingTransactions(); // Rafraîchir la liste
        },
        error: (err) => {
          alert('Échec de l\'approbation.');
          console.error(err);
        }
      });
    }
  }

  /**
   * Gère le rejet d'une transaction.
   */
  onReject(transaction: any): void {
    if (confirm(`Confirmer le REJET de la transaction #${transaction.id} (${transaction.amount} XOF)?`)) {
      this.adminService.rejectTransaction(transaction.id).subscribe({
        next: () => {
          alert('Transaction rejetée !');
          this.loadPendingTransactions(); // Rafraîchir la liste
        },
        error: (err) => {
          alert('Échec du rejet.');
          console.error(err);
        }
      });
    }
  }
}