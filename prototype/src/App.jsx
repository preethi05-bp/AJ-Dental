import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { BookingProvider } from './context/BookingContext';
import { Layout } from './components/Layout';
import { HomePage } from './pages/HomePage';
import { AboutPage } from './pages/AboutPage';
import { TreatmentsPage } from './pages/TreatmentsPage';
import { TreatmentDetailPage } from './pages/TreatmentDetailPage';
import { PedoCarePage } from './pages/PedoCarePage';
import { VisitingDentistsPage } from './pages/VisitingDentistsPage';
import { VisitingDentistDetailPage } from './pages/VisitingDentistDetailPage';
import { DentalTourismPage } from './pages/DentalTourismPage';
import { GalleryPage } from './pages/GalleryPage';
import { ContactPage } from './pages/ContactPage';
import { FaqPage } from './pages/FaqPage';
import { PrivacyPolicyPage, SitemapPage, TermsPage } from './pages/LegalPages';

export function App() {
  return (
    <BookingProvider>
      <BrowserRouter>
        <Layout>
          <Routes>
            <Route path="/" element={<HomePage />} />
            <Route path="/about" element={<AboutPage />} />
            <Route path="/treatments" element={<TreatmentsPage />} />
            <Route path="/treatments/:slug" element={<TreatmentDetailPage />} />
            <Route path="/riyas-pedo-care" element={<PedoCarePage />} />
            <Route path="/visiting-dentists" element={<VisitingDentistsPage />} />
            <Route path="/visiting-dentists/:slug" element={<VisitingDentistDetailPage />} />
            <Route path="/dental-tourism" element={<DentalTourismPage />} />
            <Route path="/gallery" element={<GalleryPage />} />
            <Route path="/contact" element={<ContactPage />} />
            <Route path="/faq" element={<FaqPage />} />
            <Route path="/privacy-policy" element={<PrivacyPolicyPage />} />
            <Route path="/terms-of-service" element={<TermsPage />} />
            <Route path="/sitemap" element={<SitemapPage />} />
            <Route path="*" element={<Navigate to="/" replace />} />
          </Routes>
        </Layout>
      </BrowserRouter>
    </BookingProvider>
  );
}

export default App;
