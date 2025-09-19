import React from 'react';
import { Link } from 'react-router-dom';
import { Facebook, Instagram, Twitter, Youtube, Mail } from 'lucide-react';
import { footerLinks } from '../data/mock';

const Footer = ({ language }) => {
  const getText = (fr, en) => language === 'fr' ? fr : en;

  return (
    <footer className="site-footer">
      <div className="container">
        <div className="footer-content">
          {/* Brand & Newsletter */}
          <div className="footer-section">
            <Link to="/" className="site-logo">
              Style<span className="highlight">etmode</span>
            </Link>
            <p>
              {getText(
                'Découvrez notre collection exclusive de vêtements de luxe et d\'accessoires de mode.',
                'Discover our exclusive collection of luxury clothing and fashion accessories.'
              )}
            </p>
            
            <div className="newsletter-section">
              <h4>{getText('Restez informé', 'Stay updated')}</h4>
              <form className="newsletter-form">
                <input 
                  type="email" 
                  placeholder={getText('Votre email', 'Your email')}
                  required
                />
                <button type="submit">
                  <Mail size={18} />
                  {getText('S\'abonner', 'Subscribe')}
                </button>
              </form>
            </div>

            <div className="social-links">
              <a href="#" className="social-link" aria-label="Facebook">
                <Facebook size={20} />
              </a>
              <a href="#" className="social-link" aria-label="Instagram">
                <Instagram size={20} />
              </a>
              <a href="#" className="social-link" aria-label="Twitter">
                <Twitter size={20} />
              </a>
              <a href="#" className="social-link" aria-label="Youtube">
                <Youtube size={20} />
              </a>
            </div>
          </div>

          {/* Company Links */}
          <div className="footer-section">
            <h3>{getText('Entreprise', 'Company')}</h3>
            <ul className="footer-links">
              {footerLinks.company.map(link => (
                <li key={link.slug}>
                  <Link to={`/${link.slug}`}>
                    {getText(link.name, link.nameEn)}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Customer Service */}
          <div className="footer-section">
            <h3>{getText('Service Client', 'Customer Service')}</h3>
            <ul className="footer-links">
              {footerLinks.customerService.map(link => (
                <li key={link.slug}>
                  <Link to={`/${link.slug}`}>
                    {getText(link.name, link.nameEn)}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Information */}
          <div className="footer-section">
            <h3>{getText('Informations', 'Information')}</h3>
            <ul className="footer-links">
              {footerLinks.info.map(link => (
                <li key={link.slug}>
                  <Link to={`/${link.slug}`}>
                    {getText(link.name, link.nameEn)}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Legal */}
          <div className="footer-section">
            <h3>{getText('Légal', 'Legal')}</h3>
            <ul className="footer-links">
              {footerLinks.legal.map(link => (
                <li key={link.slug}>
                  <Link to={`/${link.slug}`}>
                    {getText(link.name, link.nameEn)}
                  </Link>
                </li>
              ))}
            </ul>
          </div>
        </div>

        <div className="footer-bottom">
          <p>
            © 2024 StyleetMode. {getText('Tous droits réservés.', 'All rights reserved.')}
          </p>
        </div>
      </div>
    </footer>
  );
};

export default Footer;