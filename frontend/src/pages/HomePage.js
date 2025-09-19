import React from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Star, Truck, Shield, RotateCcw, Award } from 'lucide-react';
import ProductCard from '../components/ProductCard';
import { heroContent, featuredProducts, weeklyOffers, newArrivals, services, categories } from '../data/mock';

const HomePage = ({ 
  language, 
  onAddToCart, 
  onAddToWishlist, 
  onQuickView 
}) => {
  const getText = (fr, en) => language === 'fr' ? fr : en;
  const heroData = heroContent[language];

  const getServiceIcon = (iconText) => {
    const icons = {
      '🚚': <Truck size={28} />,
      '🔒': <Shield size={28} />,
      '↩️': <RotateCcw size={28} />,
      '💎': <Award size={28} />
    };
    return icons[iconText] || <Star size={28} />;
  };

  return (
    <div className="homepage">
      {/* Hero Section */}
      <section className="hero-section">
        <div className="container">
          <div className="hero-content">
            <div className="hero-text">
              <div className="hero-badge">{heroData.badge}</div>
              <h1 className="hero-title">{heroData.title}</h1>
              <p className="hero-subtitle">{heroData.subtitle}</p>
              
              <div className="promotion-box">
                <div className="promotion-content">
                  <div className="promotion-icon">
                    <Truck size={28} />
                  </div>
                  <div className="promotion-text">
                    <h4>{heroData.promotion.title}</h4>
                    <p>{heroData.promotion.subtitle}</p>
                  </div>
                </div>
              </div>

              <div className="hero-buttons">
                <Link to="/category/dresses" className="btn btn-primary">
                  {heroData.cta.primary}
                  <ArrowRight size={20} />
                </Link>
                <Link to="/promotions" className="btn btn-outline">
                  {heroData.cta.secondary}
                </Link>
              </div>
            </div>

            <div className="hero-images">
              <div className="hero-image-card">
                <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Fashion" />
                <div className="hero-badge-overlay promo">PROMO</div>
              </div>
              <div className="hero-image-card">
                <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Accessories" />
                <div className="hero-badge-overlay new">NOUVEAU</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Categories Section */}
      <section className="categories-section">
        <div className="container">
          <div className="section-header">
            <h2 className="section-title">
              {getText('Nos Catégories', 'Our Categories')}
            </h2>
          </div>
          <div className="categories-grid">
            {categories.slice(0, 6).map(category => (
              <Link 
                key={category.id} 
                to={`/category/${category.slug}`}
                className="category-card"
              >
                <div className="category-image">
                  <img 
                    src={category.image} 
                    alt={getText(category.name, category.nameEn)}
                  />
                </div>
                <div className="category-info">
                  <h3>{getText(category.name, category.nameEn)}</h3>
                  <p>{getText(category.description, category.description)}</p>
                </div>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* Trending Section */}
      <section className="product-section">
        <div className="container">
          <div className="section-header">
            <h2 className="section-title">
              {getText('Tendances', 'Trending')}
            </h2>
            <Link to="/category/dresses" className="view-all-link">
              {getText('Voir tout', 'View All')} <ArrowRight size={16} />
            </Link>
          </div>
          <div className="products-grid">
            {featuredProducts.map(product => (
              <ProductCard
                key={product.id}
                product={product}
                language={language}
                onAddToCart={onAddToCart}
                onAddToWishlist={onAddToWishlist}
                onQuickView={onQuickView}
              />
            ))}
          </div>
        </div>
      </section>

      {/* Weekly Offers Section */}
      <section className="product-section alt-bg">
        <div className="container">
          <div className="section-header">
            <div>
              <h2 className="section-title">
                {getText('Offres spéciales de la semaine', 'Weekly Special Offers')}
              </h2>
              <div className="countdown-timer">
                <span className="label">
                  {getText('Se termine dans:', 'Ends in:')}
                </span>
                <div className="countdown-display">2J 14H 32M</div>
              </div>
            </div>
            <Link to="/promotions" className="view-all-link">
              {getText('Toutes les offres', 'All Offers')} <ArrowRight size={16} />
            </Link>
          </div>
          <div className="products-grid">
            {weeklyOffers.map(product => (
              <ProductCard
                key={product.id}
                product={product}
                language={language}
                onAddToCart={onAddToCart}
                onAddToWishlist={onAddToWishlist}
                onQuickView={onQuickView}
              />
            ))}
          </div>
        </div>
      </section>

      {/* New Arrivals Section */}
      <section className="product-section">
        <div className="container">
          <div className="section-header">
            <h2 className="section-title">
              {getText('Nouveautés', 'New Arrivals')}
            </h2>
            <Link to="/category/dresses" className="view-all-link">
              {getText('Voir tout', 'View All')} <ArrowRight size={16} />
            </Link>
          </div>
          <div className="products-grid">
            {newArrivals.map(product => (
              <ProductCard
                key={product.id}
                product={product}
                language={language}
                onAddToCart={onAddToCart}
                onAddToWishlist={onAddToWishlist}
                onQuickView={onQuickView}
              />
            ))}
          </div>
        </div>
      </section>

      {/* Services Section */}
      <section className="services-section">
        <div className="container">
          <div className="services-grid">
            {services.map((service, index) => (
              <div key={index} className="service-item">
                <div className="service-icon">
                  {getServiceIcon(service.icon)}
                </div>
                <h3>{getText(service.title, service.titleEn)}</h3>
                <p>{getText(service.description, service.descriptionEn)}</p>
              </div>
            ))}
          </div>
        </div>
      </section>
    </div>
  );
};

export default HomePage;