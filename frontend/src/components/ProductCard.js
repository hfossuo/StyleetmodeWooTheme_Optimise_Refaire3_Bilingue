import React, { useState } from 'react';
import { Heart, Eye, ShoppingBag } from 'lucide-react';

const ProductCard = ({ product, language, onAddToCart, onAddToWishlist, onQuickView }) => {
  const [isHovered, setIsHovered] = useState(false);

  const getText = (fr, en) => language === 'fr' ? fr : en;

  const formatPrice = (price) => {
    const symbol = language === 'fr' ? '€' : '$';
    return `${price.toFixed(2)} ${symbol}`;
  };

  const getBadgeText = (badge) => {
    const badges = {
      'PROMO': { fr: 'PROMO', en: 'SALE' },
      'NOUVEAU': { fr: 'NOUVEAU', en: 'NEW' },
      'VEDETTE': { fr: 'VEDETTE', en: 'FEATURED' }
    };
    return getText(badges[badge]?.fr || badge, badges[badge]?.en || badge);
  };

  return (
    <div 
      className="product-card"
      onMouseEnter={() => setIsHovered(true)}
      onMouseLeave={() => setIsHovered(false)}
    >
      <div className="product-image">
        <img 
          src={isHovered && product.hoverImage ? product.hoverImage : product.image}
          alt={getText(product.name, product.nameEn)}
          className="product-img"
        />
        
        {/* Product Badges */}
        {product.badge && (
          <div className="product-badges">
            <span className={`product-badge ${product.badge.toLowerCase()}`}>
              {getBadgeText(product.badge)}
            </span>
          </div>
        )}

        {product.discount && (
          <div className="discount-badge">
            -{product.discount}%
          </div>
        )}

        {/* Product Actions */}
        <div className="product-actions">
          <button 
            className="product-action-btn"
            onClick={() => onAddToWishlist(product)}
            aria-label={getText('Ajouter aux favoris', 'Add to wishlist')}
          >
            <Heart size={18} />
          </button>
          <button 
            className="product-action-btn"
            onClick={() => onQuickView(product)}
            aria-label={getText('Aperçu rapide', 'Quick view')}
          >
            <Eye size={18} />
          </button>
        </div>
      </div>

      <div className="product-info">
        <div className="product-category">
          {product.category}
        </div>
        <h3 className="product-name">
          {getText(product.name, product.nameEn)}
        </h3>
        
        <div className="product-price">
          {product.originalPrice && (
            <>
              <span className="original-price">{formatPrice(product.originalPrice)}</span>
              <span className="current-price">{formatPrice(product.price)}</span>
            </>
          )}
          {!product.originalPrice && (
            <span className="current-price">{formatPrice(product.price)}</span>
          )}
        </div>

        {product.originalPrice && product.discount && (
          <div className="price-savings">
            {getText(`Économisez ${formatPrice(product.originalPrice - product.price)}`, 
                    `Save ${formatPrice(product.originalPrice - product.price)}`)}
          </div>
        )}

        <button 
          className="add-to-cart-btn"
          onClick={() => onAddToCart(product)}
          disabled={!product.inStock}
        >
          <ShoppingBag size={16} />
          {product.inStock 
            ? getText('Ajouter au panier', 'Add to cart')
            : getText('Rupture de stock', 'Out of stock')
          }
        </button>
      </div>
    </div>
  );
};

export default ProductCard;