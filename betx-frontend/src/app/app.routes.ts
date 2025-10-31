import { Routes } from '@angular/router';
import { AuthGuard } from './guards/auth.guard';
import { AdminDashboardComponent } from './pages/admin/admin-dashboard/admin-dashboard.component';
import { adminGuard } from './guards/admin/guard';
import { DepositComponent } from './pages/deposit/deposit.component';
import { PaymentStatusComponent } from './payment-status/payment-status.component';

// Lazy loading des composants autonomes pour de meilleures performances
export const routes: Routes = [
  { 
    path: 'login', 
    loadComponent: () => import('./components/auth/login/login.component').then(m => m.LoginComponent)
  },
  { 
    path: 'register', 
    loadComponent: () => import('./components/auth/register/register.component').then(m => m.RegisterComponent)
  },
  
  // Routes protégées
  { 
    path: 'dashboard', 
    loadComponent: () => import('./pages/dashboard/dashboard.component').then(m => m.DashboardComponent),
    canActivate: [AuthGuard] // Utilise le Guard
  },
  { 
    path: 'transactions', 
    loadComponent: () => import('./pages/transactions/transactions.component').then(m => m.TransactionsComponent), 
    canActivate: [AuthGuard] 
  },
  { 
    path: 'settings', 
    loadComponent: () => import('./pages/settings/settings.component').then(m => m.SettingsComponent), 
    canActivate: [AuthGuard] 
  },
  { 
        path: 'admin', 
        component: AdminDashboardComponent, 
        canActivate: [adminGuard], 
        title: 'Admin Dashboard' 
    },
  
    { path: 'deposit', component: DepositComponent }, // Route du formulaire
  { path: 'payment/status', component: PaymentStatusComponent },

  
  { path: '', redirectTo: '/dashboard', pathMatch: 'full' },
  { path: '**', redirectTo: '/dashboard' }
];