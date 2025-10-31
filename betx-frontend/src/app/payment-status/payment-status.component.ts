import { CommonModule } from '@angular/common';
import { Component, OnInit } from '@angular/core';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { ActivatedRoute, Params, RouterLink } from '@angular/router';

@Component({
  selector: 'app-payment-status',
  standalone: true,
  imports: [
    CommonModule,
    FormsModule,
    ReactiveFormsModule,
    RouterLink,
  ],
  templateUrl: './payment-status.component.html',
  styleUrls: ['./payment-status.component.css']
})
export class PaymentStatusComponent implements OnInit {

  paymentStatus: string = 'loading'; // 'approved', 'canceled', 'declined', 'error'
  transactionId: string | null = null;
  
  // NOTE: On se fie aux paramètres FedaPay.
  // FedaPay renvoie : ?id={fedapay_tx_id}&status={approved|canceled|declined}
  // Votre backend renvoie : ?tx_ref={local_tx_id} (si vous l'avez configuré)

  constructor(private route: ActivatedRoute) { }

  ngOnInit(): void {
    // Écoute les paramètres de la route (query params)
    this.route.queryParams.subscribe((params: Params) => {
      
      // 1. Récupérer le statut FedaPay
      const status = params['status'];
      
      // 2. Récupérer l'ID de la transaction locale (si vous l'avez inclus)
      this.transactionId = params['tx_ref'] || null;

      if (status) {
        // Normalisation et affichage
        this.setPaymentStatus(status.toLowerCase());
      } else {
        this.paymentStatus = 'error';
      }
    });
  }

  /** Met à jour le statut interne du composant */
  setPaymentStatus(status: string): void {
    switch (status) {
      case 'approved':
        this.paymentStatus = 'approved';
        break;
      case 'canceled':
      case 'declined':
        this.paymentStatus = 'canceled';
        break;
      default:
        this.paymentStatus = 'error';
    }
  }
}