import React, { useState, useEffect } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { Search, Heart, User, ShoppingBag, Menu, X, Truck, Phone } from 'lucide-react';
import { categories } from '../data/mock';
import LanguageSelector from './LanguageSelector';

const Header = ({ language, onLanguageChange, cartCount = 0, wishlistCount = 0 }) => {
  const [isMenuOpen, setIsMenuOpen] = useState(false);
  const [isSearchOpen, setIsSearchOpen] = useState(false);
  const [isScrolled, setIsScrolled] = useState(false);
  const location = useLocation();

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 10);
    };
    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const toggleMenu = () => setIsMenuOpen(!isMenuOpen);
  const toggleSearch = () => setIsSearchOpen(!isSearchOpen);

  const getText = (fr, en) => language === 'fr' ? fr : en;

  return (
    <>
      <header className={`site-header ${isScrolled ? 'scrolled' : ''}`}>
        {/* Header Top Bar */}
        <div className="header-top">
          <div className="container">
            <div className="header-top-left">
              <span className="flex items-center gap-2">
                <Truck size={16} />
                {getText('Livraison gratuite dès 75$', 'Free shipping over $75')}
              </span>
            </div>
            <div className="header-top-right">
              <LanguageSelector 
                currentLanguage={language} 
                onLanguageChange={onLanguageChange} 
              />
              <span className="divider">|</span>
              <Link to="/contact" className="header-top-link flex items-center gap-1">
                <Phone size={14} />
                {getText('Service client', 'Customer Service')}
              </Link>
            </div>
          </div>
        </div>

        {/* Main Header */}
        <div className="header-main">
          <div className="container">
            <div className="header-content">
              {/* Logo */}
              <div className="site-branding">
                <Link to="/" className="site-logo">
                  Style<span className="highlight">etmode</span>
                </Link>
              </div>

              {/* Main Navigation */}
              <nav className="main-navigation">
                <ul className="nav-menu">
                  {categories.map(category => (
                    <li key={category.id}>
                      <Link 
                        to={`/category/${category.slug}`}
                        className={location.pathname.includes(category.slug) ? 'active' : ''}
                      >
                        {getText(category.name, category.nameEn)}
                      </Link>
                    </li>
                  ))}
                  <li>
                    <Link to="/promotions">
                      {getText('Promotions', 'Sale')}
                    </Link>
                  </li>
                </ul>
              </nav>

              {/* Header Actions */}
              <div className="header-actions">
                <button 
                  className="header-action search-toggle" 
                  onClick={toggleSearch}
                  aria-label={getText('Ouvrir la recherche', 'Open search')}
                >
                  <Search size={20} />
                </button>

                <button className="header-action wishlist-toggle">
                  <Heart size={20} />
                  {wishlistCount > 0 && (
                    <span className="cart-count">{wishlistCount}</span>
                  )}
                </button>

                <Link to="/account" className="header-action account-link">
                  <User size={20} />
                </Link>

                <Link to="/cart" className="header-action cart-link">
                  <ShoppingBag size={20} />
                  {cartCount > 0 && (
                    <span className="cart-count">{cartCount}</span>
                  )}
                </Link>

                <button 
                  className="mobile-menu-toggle"
                  onClick={toggleMenu}
                  aria-label={getText('Menu mobile', 'Mobile menu')}
                >
                  {isMenuOpen ? <X size={24} /> : <Menu size={24} />}
                </button>
              </div>
            </div>

            {/* Mobile Menu */}
            {isMenuOpen && (
              <div className="mobile-menu active">
                <ul className="nav-menu">
                  {categories.map(category => (
                    <li key={category.id}>
                      <Link 
                        to={`/category/${category.slug}`}
                        onClick={() => setIsMenuOpen(false)}
                      >
                        {getText(category.name, category.nameEn)}
                      </Link>
                    </li>
                  ))}
                  <li>
                    <Link 
                      to="/promotions"
                      onClick={() => setIsMenuOpen(false)}
                    >
                      {getText('Promotions', 'Sale')}
                    </Link>
                  </li>
                </ul>
              </div>
            )}
          </div>
        </div>
      </header>

      {/* Search Overlay */}
      {isSearchOpen && (
        <div className="search-overlay active">
          <div className="search-overlay-content">
            <button 
              className="search-close" 
              onClick={toggleSearch}
              aria-label={getText('Fermer la recherche', 'Close search')}
            >
              <X size={24} />
            </button>
            <div className="search-overlay-inner">
              <h2 className="search-title">
                {getText('Rechercher des produits', 'Search products')}
              </h2>
              <div className="search-form-wrapper">
                <div className="search-form">
                  <input 
                    type="text" 
                    placeholder={getText('Que recherchez-vous?', 'What are you looking for?')}
                    className="search-input"
                    autoFocus
                  />
                  <button className="search-submit">
                    <Search size={20} />
                  </button>
                </div>
              </div>
              <div className="search-suggestions">
                <p className="search-suggestions-title">
                  {getText('Suggestions populaires:', 'Popular suggestions:')}
                </p>
                <div className="search-tags">
                  <Link to="/category/dresses" className="search-tag">
                    {getText('Robes', 'Dresses')}
                  </Link>
                  <Link to="/category/bags" className="search-tag">
                    {getText('Sacs', 'Bags')}
                  </Link>
                  <Link to="/category/shoes" className="search-tag">
                    {getText('Chaussures', 'Shoes')}
                  </Link>
                  <Link to="/promotions" className="search-tag">
                    {getText('Promotions', 'Sale')}
                  </Link>
                </div>
              </div>
            </div>
          </div>
        </div>
      )}
    </>
  );
};

export default Header;