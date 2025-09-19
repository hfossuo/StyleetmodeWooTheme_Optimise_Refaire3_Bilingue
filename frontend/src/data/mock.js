// Mock data for StyleetMode.ca clone

// Product categories data
export const categories = [
  {
    id: 'dresses',
    name: 'Robes',
    nameEn: 'Dresses',
    slug: 'dresses',
    image: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Découvrez notre collection exclusive de robes élégantes'
  },
  {
    id: 'bags',
    name: 'Sacs',
    nameEn: 'Bags',
    slug: 'bags',
    image: 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Sacs de luxe pour compléter votre look'
  },
  {
    id: 'tops',
    name: 'Hauts',
    nameEn: 'Tops',
    slug: 'tops',
    image: 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Collection de hauts tendance et élégants'
  },
  {
    id: 'sunglasses',
    name: 'Lunettes de soleil',
    nameEn: 'Sunglasses',
    slug: 'sunglasses',
    image: 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Lunettes de soleil de marques prestigieuses'
  },
  {
    id: 'watches',
    name: 'Montres',
    nameEn: 'Watches',
    slug: 'watches',
    image: 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Montres élégantes pour femmes et hommes'
  },
  {
    id: 'shoes',
    name: 'Chaussures',
    nameEn: 'Shoes',
    slug: 'shoes',
    image: 'https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Chaussures de luxe pour toutes occasions'
  },
  {
    id: 'tracksuits',
    name: 'Survêtements',
    nameEn: 'Tracksuits',
    slug: 'tracksuits',
    image: 'https://images.unsplash.com/photo-1506629905607-0b3ac808b1d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Survêtements confortables et stylés'
  },
  {
    id: 'sweaters',
    name: 'Pulls',
    nameEn: 'Sweaters',
    slug: 'sweaters',
    image: 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Pulls chauds et élégants'
  },
  {
    id: 'belts',
    name: 'Ceintures',
    nameEn: 'Belts',
    slug: 'belts',
    image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    description: 'Ceintures de cuir de qualité supérieure'
  }
];

// Sample products for each category
export const products = {
  dresses: [
    {
      id: 1,
      name: 'Robe Élégante Noir',
      nameEn: 'Elegant Black Dress',
      price: 185.99,
      originalPrice: 249.99,
      image: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      hoverImage: 'https://images.unsplash.com/photo-1566479179817-c0b23130c43f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Robes',
      badge: 'PROMO',
      discount: 25,
      inStock: true,
      featured: true
    },
    {
      id: 2,
      name: 'Robe Cocktail Rose',
      nameEn: 'Pink Cocktail Dress',
      price: 299.99,
      image: 'https://images.unsplash.com/photo-1566479179817-c0b23130c43f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      hoverImage: 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Robes',
      badge: 'NOUVEAU',
      inStock: true
    }
  ],
  bags: [
    {
      id: 3,
      name: 'Sac à Main Cuir Premium',
      nameEn: 'Premium Leather Handbag',
      price: 459.99,
      originalPrice: 599.99,
      image: 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      hoverImage: 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Sacs',
      badge: 'VEDETTE',
      discount: 23,
      inStock: true,
      featured: true
    }
  ],
  tops: [
    {
      id: 4,
      name: 'Blouse Soie Blanche',
      nameEn: 'White Silk Blouse',
      price: 129.99,
      image: 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Hauts',
      inStock: true
    }
  ],
  sunglasses: [
    {
      id: 5,
      name: 'Lunettes Aviateur Luxury',
      nameEn: 'Luxury Aviator Sunglasses',
      price: 189.99,
      originalPrice: 249.99,
      image: 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Lunettes de soleil',
      badge: 'PROMO',
      discount: 24,
      inStock: true
    }
  ],
  watches: [
    {
      id: 6,
      name: 'Montre Or Rose Élégante',
      nameEn: 'Elegant Rose Gold Watch',
      price: 349.99,
      image: 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Montres',
      badge: 'NOUVEAU',
      inStock: true,
      featured: true
    }
  ],
  shoes: [
    {
      id: 7,
      name: 'Escarpins Noirs Classiques',
      nameEn: 'Classic Black Heels',
      price: 199.99,
      originalPrice: 279.99,
      image: 'https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Chaussures',
      badge: 'PROMO',
      discount: 29,
      inStock: true
    }
  ],
  tracksuits: [
    {
      id: 8,
      name: 'Survêtement Coton Bio',
      nameEn: 'Organic Cotton Tracksuit',
      price: 89.99,
      image: 'https://images.unsplash.com/photo-1506629905607-0b3ac808b1d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Survêtements',
      inStock: true
    }
  ],
  sweaters: [
    {
      id: 9,
      name: 'Pull Cachemire Beige',
      nameEn: 'Beige Cashmere Sweater',
      price: 229.99,
      image: 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Pulls',
      badge: 'NOUVEAU',
      inStock: true
    }
  ],
  belts: [
    {
      id: 10,
      name: 'Ceinture Cuir Italien',
      nameEn: 'Italian Leather Belt',
      price: 79.99,
      originalPrice: 99.99,
      image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
      category: 'Ceintures',
      badge: 'PROMO',
      discount: 20,
      inStock: true
    }
  ]
};

// Featured/trending products (mixed from all categories)
export const featuredProducts = [
  products.dresses[0],
  products.bags[0], 
  products.watches[0],
  products.shoes[0]
];

// Special offers/promotions
export const weeklyOffers = [
  products.dresses[0],
  products.bags[0],
  products.sunglasses[0],
  products.shoes[0],
  products.belts[0]
];

// New arrivals
export const newArrivals = [
  products.dresses[1],
  products.watches[0],
  products.sweaters[0]
];

// Footer links data
export const footerLinks = {
  company: [
    { name: 'À propos', nameEn: 'About', slug: 'about' },
    { name: 'Notre histoire', nameEn: 'Our Story', slug: 'our-story' },
    { name: 'Carrières', nameEn: 'Careers', slug: 'careers' },
    { name: 'Blog', nameEn: 'Blog', slug: 'blog' }
  ],
  customerService: [
    { name: 'Contactez-nous', nameEn: 'Contact Us', slug: 'contact' },
    { name: 'FAQ', nameEn: 'FAQ', slug: 'faq' },
    { name: 'Guide des tailles', nameEn: 'Size Guide', slug: 'size-guide' },
    { name: 'Politique de retour', nameEn: 'Return Policy', slug: 'return-policy' }
  ],
  legal: [
    { name: 'Conditions générales', nameEn: 'Terms & Conditions', slug: 'terms' },
    { name: 'Politique de confidentialité', nameEn: 'Privacy Policy', slug: 'privacy' },
    { name: 'Mentions légales', nameEn: 'Legal Notice', slug: 'legal' },
    { name: 'Cookies', nameEn: 'Cookies', slug: 'cookies' }
  ],
  info: [
    { name: 'Livraison', nameEn: 'Shipping Info', slug: 'shipping' },
    { name: 'Paiements sécurisés', nameEn: 'Secure Payments', slug: 'payments' },
    { name: 'Programme fidélité', nameEn: 'Loyalty Program', slug: 'loyalty' },
    { name: 'Carte cadeau', nameEn: 'Gift Card', slug: 'gift-card' }
  ]
};

// Language options
export const languages = [
  { code: 'fr', name: 'Français', flag: '🇫🇷' },
  { code: 'en', name: 'English', flag: '🇺🇸' }
];

// Hero section content
export const heroContent = {
  fr: {
    badge: 'Collection Automne 2024',
    title: 'Vêtements de luxe pour femmes et hommes',
    subtitle: 'Découvrez notre sélection exclusive de vêtements de créateurs, accessoires et plus encore. Élégance et tendance à portée de main.',
    promotion: {
      title: 'Livraison GRATUITE',
      subtitle: 'dès 75$ d\'achat'
    },
    cta: {
      primary: 'Découvrir la collection',
      secondary: 'Voir les promotions'
    }
  },
  en: {
    badge: 'Fall 2024 Collection',
    title: 'Luxury clothing for women and men',
    subtitle: 'Discover our exclusive selection of designer clothing, accessories and more. Elegance and trends at your fingertips.',
    promotion: {
      title: 'FREE Delivery',
      subtitle: 'on orders over $75'
    },
    cta: {
      primary: 'Discover Collection',
      secondary: 'View Promotions'
    }
  }
};

// Services/features
export const services = [
  {
    icon: '🚚',
    title: 'Livraison gratuite',
    titleEn: 'Free shipping',
    description: 'Livraison gratuite dès 75$ d\'achat',
    descriptionEn: 'Free shipping on orders over $75'
  },
  {
    icon: '🔒',
    title: 'Paiements sécurisés',
    titleEn: 'Secure payments',
    description: 'Vos données sont protégées',
    descriptionEn: 'Your data is protected'
  },
  {
    icon: '↩️',
    title: 'Retours gratuits',
    titleEn: 'Free returns',
    description: 'Retours sous 30 jours',
    descriptionEn: '30-day returns'
  },
  {
    icon: '💎',
    title: 'Qualité premium',
    titleEn: 'Premium quality',
    description: 'Matériaux de première qualité',
    descriptionEn: 'First-class materials'
  }
];