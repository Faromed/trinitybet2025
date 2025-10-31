import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

// Assurez-vous d'avoir une URL de base dans votre environnement Angular (ex: 'http://localhost:8000/api')
const API_URL = 'http://localhost:8000/api'; 

interface PaymentInitiationResponse {
  success: boolean;
  redirect_url: string;
  message: string;
}

@Injectable({
  providedIn: 'root'
})
export class PaymentService {

  constructor(private http: HttpClient) { }

  /**
   * Appelle le backend Laravel pour créer une transaction FedaPay et obtenir l'URL de redirection.
   * @param data Les données de dépôt (montant, méthode, etc.)
   */
  initiateDeposit(data: { amount: number, method: string, target_xbet_id: string, redirect_route: string, phone_number?: string }): Observable<PaymentInitiationResponse> {
    
    // Le backend (Laravel) s'attend à ces champs dans la requête POST
    return this.http.post<PaymentInitiationResponse>(`${API_URL}/payment/initiate`, data);
  }
}