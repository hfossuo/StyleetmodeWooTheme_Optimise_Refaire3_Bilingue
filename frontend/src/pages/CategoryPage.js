import React, { useState, useMemo } from 'react';
import { useParams, Link } from 'react-router-dom';
import { Filter, Grid, List, ChevronDown } from 'lucide-react';
import ProductCard from '../components/ProductCard';
import { categories, products } from '../data/mock';

const CategoryPage = ({ 
  language, 
  onAddToCart, 
  onAddToWishlist, 
  onQuickView 
}) => {
  const { slug } = useParams();
  const [viewMode, setViewMode] = useState('grid');
  const [sortBy, setSortBy] = useState('featured');
  const [priceRange, setPriceRange] = useState([0, 1000]);
  const [showFilters, setShowFilters] = useState(false);

  const getText = (fr, en) => language === 'fr' ? fr : en;

  const category = categories.find(cat => cat.slug === slug);
  const categoryProducts = products[slug] || [];

  const filteredProducts = useMemo(() => {
    let filtered = [...categoryProducts];

    // Filter by price range
    filtered = filtered.filter(product => 
      product.price >= priceRange[0] && product.price <= priceRange[1]
    );

    // Sort products
    switch (sortBy) {
      case 'price-low':
        filtered.sort((a, b) => a.price - b.price);
        break;
      case 'price-high':
        filtered.sort((a, b) => b.price - a.price);
        break;
      case 'newest':
        filtered.sort((a, b) => b.id - a.id);
        break;
      default:
        // Featured - keep original order but put featured items first
        filtered.sort((a, b) => {
          if (a.featured && !b.featured) return -1;
          if (!a.featured && b.featured) return 1;
          return 0;
        });
    }

    return filtered;
  }, [categoryProducts, sortBy, priceRange]);

  if (!category) {
    return (
      <div className="category-not-found">
        <div className="container">
          <h1>{getText('Catégorie non trouvée', 'Category not found')}</h1>
          <Link to="/" className="btn btn-primary">
            {getText('Retour à l\'accueil', 'Back to Home')}
          </Link>
        </div>
      </div>
    );
  }

  const sortOptions = [
    { value: 'featured', label: getText('Mis en avant', 'Featured') },
    { value: 'newest', label: getText('Plus récents', 'Newest') },
    { value: 'price-low', label: getText('Prix croissant', 'Price: Low to High') },
    { value: 'price-high', label: getText('Prix décroissant', 'Price: High to Low') }
  ];

  return (
    <div className="category-page">
      <div className="container">
        {/* Breadcrumb */}
        <nav className="breadcrumb">
          <Link to="/">{getText('Accueil', 'Home')}</Link>
          <span>/</span>
          <span>{getText(category.name, category.nameEn)}</span>
        </nav>

        {/* Category Header */}
        <div className="category-header">
          <div className="category-info">
            <h1 className="category-title">
              {getText(category.name, category.nameEn)}
            </h1>
            <p className="category-description">
              {getText(category.description, category.description)}
            </p>
          </div>
          <div className="category-image">
            <img 
              src={category.image} 
              alt={getText(category.name, category.nameEn)}
            />
          </div>
        </div>

        {/* Filters & Sort Bar */}
        <div className="products-toolbar">
          <div className="toolbar-left">
            <button 
              className="filter-toggle"
              onClick={() => setShowFilters(!showFilters)}
            >
              <Filter size={20} />
              {getText('Filtres', 'Filters')}
            </button>
            <span className="results-count">
              {filteredProducts.length} {getText('produits', 'products')}
            </span>
          </div>

          <div className="toolbar-right">
            <div className="sort-dropdown">
              <select 
                value={sortBy} 
                onChange={(e) => setSortBy(e.target.value)}
                className="sort-select"
              >
                {sortOptions.map(option => (
                  <option key={option.value} value={option.value}>
                    {option.label}
                  </option>
                ))}
              </select>
              <ChevronDown size={16} />
            </div>

            <div className="view-mode-toggle">
              <button 
                className={`view-btn ${viewMode === 'grid' ? 'active' : ''}`}
                onClick={() => setViewMode('grid')}
              >
                <Grid size={20} />
              </button>
              <button 
                className={`view-btn ${viewMode === 'list' ? 'active' : ''}`}
                onClick={() => setViewMode('list')}
              >
                <List size={20} />
              </button>
            </div>
          </div>
        </div>

        <div className="category-content">
          {/* Sidebar Filters */}
          {showFilters && (
            <aside className="filters-sidebar">
              <h3>{getText('Filtres', 'Filters')}</h3>
              
              <div className="filter-group">
                <h4>{getText('Prix', 'Price')}</h4>
                <div className="price-range">
                  <input 
                    type="range" 
                    min="0" 
                    max="1000" 
                    value={priceRange[1]}
                    onChange={(e) => setPriceRange([priceRange[0], parseInt(e.target.value)])}
                  />
                  <div className="price-labels">
                    <span>{language === 'fr' ? '€' : '$'}0</span>
                    <span>{language === 'fr' ? '€' : '$'}{priceRange[1]}</span>
                  </div>
                </div>
              </div>

              <div className="filter-group">
                <h4>{getText('Disponibilité', 'Availability')}</h4>
                <label className="filter-checkbox">
                  <input type="checkbox" defaultChecked />
                  {getText('En stock', 'In stock')}
                </label>
              </div>
            </aside>
          )}

          {/* Products Grid */}
          <main className="products-main">
            {filteredProducts.length > 0 ? (
              <div className={`products-grid ${viewMode}`}>
                {filteredProducts.map(product => (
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
            ) : (
              <div className="no-products">
                <h3>{getText('Aucun produit trouvé', 'No products found')}</h3>
                <p>{getText('Essayez d\'ajuster vos filtres', 'Try adjusting your filters')}</p>
              </div>
            )}
          </main>
        </div>
      </div>
    </div>
  );
};

export default CategoryPage;