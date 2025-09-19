import React from 'react';
import { useParams, Link } from 'react-router-dom';
import { ArrowLeft, Mail, Phone, MapPin, Clock } from 'lucide-react';

const FooterPages = ({ language }) => {
  const { slug } = useParams();
  const getText = (fr, en) => language === 'fr' ? fr : en;

  const pageContent = {
    about: {
      title: { fr: 'À propos de nous', en: 'About Us' },
      content: {
        fr: (
          <div>
            <h2>Notre Histoire</h2>
            <p>StyleetMode est née de la passion pour la mode et l'élégance. Depuis notre création, nous nous efforçons de proposer les plus belles pièces de créateurs pour femmes et hommes exigeants.</p>
            
            <h3>Notre Mission</h3>
            <p>Rendre la mode de luxe accessible tout en maintenant les plus hauts standards de qualité et de service client.</p>
            
            <h3>Nos Valeurs</h3>
            <ul>
              <li>Qualité exceptionnelle</li>
              <li>Service client irréprochable</li>
              <li>Innovation constante</li>
              <li>Respect de l'environnement</li>
            </ul>
          </div>
        ),
        en: (
          <div>
            <h2>Our Story</h2>
            <p>StyleetMode was born from a passion for fashion and elegance. Since our creation, we strive to offer the most beautiful designer pieces for demanding women and men.</p>
            
            <h3>Our Mission</h3>
            <p>Making luxury fashion accessible while maintaining the highest standards of quality and customer service.</p>
            
            <h3>Our Values</h3>
            <ul>
              <li>Exceptional quality</li>
              <li>Impeccable customer service</li>
              <li>Constant innovation</li>
              <li>Environmental respect</li>
            </ul>
          </div>
        )
      }
    },
    contact: {
      title: { fr: 'Contactez-nous', en: 'Contact Us' },
      content: {
        fr: (
          <div>
            <div className="contact-info">
              <div className="contact-item">
                <Mail size={24} />
                <div>
                  <h4>Email</h4>
                  <p>contact@styleetmode.ca</p>
                </div>
              </div>
              
              <div className="contact-item">
                <Phone size={24} />
                <div>
                  <h4>Téléphone</h4>
                  <p>+1 (514) 123-4567</p>
                </div>
              </div>
              
              <div className="contact-item">
                <MapPin size={24} />
                <div>
                  <h4>Adresse</h4>
                  <p>123 Rue de la Mode<br />Montréal, QC H2Y 1N2</p>
                </div>
              </div>
              
              <div className="contact-item">
                <Clock size={24} />
                <div>
                  <h4>Horaires</h4>
                  <p>Lun-Ven: 9h-18h<br />Sam-Dim: 10h-17h</p>
                </div>
              </div>
            </div>
            
            <form className="contact-form">
              <div className="form-row">
                <div className="form-group">
                  <label>Nom *</label>
                  <input type="text" required />
                </div>
                <div className="form-group">
                  <label>Email *</label>
                  <input type="email" required />
                </div>
              </div>
              <div className="form-group">
                <label>Sujet</label>
                <input type="text" />
              </div>
              <div className="form-group">
                <label>Message *</label>
                <textarea rows="5" required></textarea>
              </div>
              <button type="submit" className="btn btn-primary">Envoyer</button>
            </form>
          </div>
        ),
        en: (
          <div>
            <div className="contact-info">
              <div className="contact-item">
                <Mail size={24} />
                <div>
                  <h4>Email</h4>
                  <p>contact@styleetmode.ca</p>
                </div>
              </div>
              
              <div className="contact-item">
                <Phone size={24} />
                <div>
                  <h4>Phone</h4>
                  <p>+1 (514) 123-4567</p>
                </div>
              </div>
              
              <div className="contact-item">
                <MapPin size={24} />
                <div>
                  <h4>Address</h4>
                  <p>123 Fashion Street<br />Montreal, QC H2Y 1N2</p>
                </div>
              </div>
              
              <div className="contact-item">
                <Clock size={24} />
                <div>
                  <h4>Hours</h4>
                  <p>Mon-Fri: 9am-6pm<br />Sat-Sun: 10am-5pm</p>
                </div>
              </div>
            </div>
            
            <form className="contact-form">
              <div className="form-row">
                <div className="form-group">
                  <label>Name *</label>
                  <input type="text" required />
                </div>
                <div className="form-group">
                  <label>Email *</label>
                  <input type="email" required />
                </div>
              </div>
              <div className="form-group">
                <label>Subject</label>
                <input type="text" />
              </div>
              <div className="form-group">
                <label>Message *</label>
                <textarea rows="5" required></textarea>
              </div>
              <button type="submit" className="btn btn-primary">Send</button>
            </form>
          </div>
        )
      }
    },
    faq: {
      title: { fr: 'FAQ', en: 'FAQ' },
      content: {
        fr: (
          <div className="faq-content">
            <div className="faq-item">
              <h4>Comment passer commande?</h4>
              <p>Ajoutez simplement vos articles au panier et suivez le processus de commande sécurisé.</p>
            </div>
            <div className="faq-item">
              <h4>Quels sont les délais de livraison?</h4>
              <p>2-3 jours ouvrables pour le Canada, 5-7 jours pour l'international.</p>
            </div>
            <div className="faq-item">
              <h4>Puis-je retourner un article?</h4>
              <p>Oui, vous avez 30 jours pour retourner un article non porté avec étiquettes.</p>
            </div>
          </div>
        ),
        en: (
          <div className="faq-content">
            <div className="faq-item">
              <h4>How to place an order?</h4>
              <p>Simply add your items to cart and follow the secure checkout process.</p>
            </div>
            <div className="faq-item">
              <h4>What are the shipping times?</h4>
              <p>2-3 business days for Canada, 5-7 days for international.</p>
            </div>
            <div className="faq-item">
              <h4>Can I return an item?</h4>
              <p>Yes, you have 30 days to return an unworn item with tags.</p>
            </div>
          </div>
        )
      }
    },
    // Add other pages...
    'size-guide': {
      title: { fr: 'Guide des tailles', en: 'Size Guide' },
      content: {
        fr: (
          <div>
            <h3>Guide des tailles pour femmes</h3>
            <table className="size-table">
              <thead>
                <tr>
                  <th>Taille</th>
                  <th>Poitrine (cm)</th>
                  <th>Taille (cm)</th>
                  <th>Hanches (cm)</th>
                </tr>
              </thead>
              <tbody>
                <tr><td>XS</td><td>78-82</td><td>60-64</td><td>86-90</td></tr>
                <tr><td>S</td><td>82-86</td><td>64-68</td><td>90-94</td></tr>
                <tr><td>M</td><td>86-90</td><td>68-72</td><td>94-98</td></tr>
                <tr><td>L</td><td>90-94</td><td>72-76</td><td>98-102</td></tr>
              </tbody>
            </table>
          </div>
        ),
        en: (
          <div>
            <h3>Women's Size Guide</h3>
            <table className="size-table">
              <thead>
                <tr>
                  <th>Size</th>
                  <th>Bust (cm)</th>
                  <th>Waist (cm)</th>
                  <th>Hips (cm)</th>
                </tr>
              </thead>
              <tbody>
                <tr><td>XS</td><td>78-82</td><td>60-64</td><td>86-90</td></tr>
                <tr><td>S</td><td>82-86</td><td>64-68</td><td>90-94</td></tr>
                <tr><td>M</td><td>86-90</td><td>68-72</td><td>94-98</td></tr>
                <tr><td>L</td><td>90-94</td><td>72-76</td><td>98-102</td></tr>
              </tbody>
            </table>
          </div>
        )
      }
    }
  };

  // Default content for pages not specifically defined
  const defaultContent = {
    title: { 
      fr: slug?.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) || 'Page', 
      en: slug?.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) || 'Page' 
    },
    content: {
      fr: <p>Contenu de la page en cours de développement.</p>,
      en: <p>Page content under development.</p>
    }
  };

  const currentPage = pageContent[slug] || defaultContent;

  return (
    <div className="footer-page">
      <div className="container">
        {/* Breadcrumb */}
        <nav className="breadcrumb">
          <Link to="/">{getText('Accueil', 'Home')}</Link>
          <span>/</span>
          <span>{getText(currentPage.title.fr, currentPage.title.en)}</span>
        </nav>

        {/* Page Header */}
        <div className="page-header">
          <Link to="/" className="back-link">
            <ArrowLeft size={20} />
            {getText('Retour', 'Back')}
          </Link>
          <h1>{getText(currentPage.title.fr, currentPage.title.en)}</h1>
        </div>

        {/* Page Content */}
        <div className="page-content">
          {getText(currentPage.content.fr, currentPage.content.en)}
        </div>
      </div>
    </div>
  );
};

export default FooterPages;