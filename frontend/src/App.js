import React, { useState, useEffect } from "react";
import { BrowserRouter, Routes, Route } from "react-router-dom";
import "./App.css";
import "./styles/styleetmode.css";

// Components
import Header from "./components/Header";
import Footer from "./components/Footer";

// Pages
import HomePage from "./pages/HomePage";
import CategoryPage from "./pages/CategoryPage";
import FooterPages from "./pages/FooterPages";

const App = () => {
  const [language, setLanguage] = useState('fr');
  const [cartCount, setCartCount] = useState(0);
  const [wishlistCount, setWishlistCount] = useState(0);
  const [cartItems, setCartItems] = useState([]);
  const [wishlistItems, setWishlistItems] = useState([]);

  // Load saved data from localStorage on component mount
  useEffect(() => {
    const savedLanguage = localStorage.getItem('styleetmode-language');
    const savedCart = localStorage.getItem('styleetmode-cart');
    const savedWishlist = localStorage.getItem('styleetmode-wishlist');

    if (savedLanguage) setLanguage(savedLanguage);
    
    if (savedCart) {
      const cart = JSON.parse(savedCart);
      setCartItems(cart);
      setCartCount(cart.reduce((total, item) => total + item.quantity, 0));
    }
    
    if (savedWishlist) {
      const wishlist = JSON.parse(savedWishlist);
      setWishlistItems(wishlist);
      setWishlistCount(wishlist.length);
    }
  }, []);

  // Save language preference
  const handleLanguageChange = (newLanguage) => {
    setLanguage(newLanguage);
    localStorage.setItem('styleetmode-language', newLanguage);
  };

  // Add to cart functionality
  const handleAddToCart = (product) => {
    const existingItem = cartItems.find(item => item.id === product.id);
    let updatedCart;

    if (existingItem) {
      updatedCart = cartItems.map(item =>
        item.id === product.id 
          ? { ...item, quantity: item.quantity + 1 }
          : item
      );
    } else {
      updatedCart = [...cartItems, { ...product, quantity: 1 }];
    }

    setCartItems(updatedCart);
    setCartCount(updatedCart.reduce((total, item) => total + item.quantity, 0));
    localStorage.setItem('styleetmode-cart', JSON.stringify(updatedCart));

    // Show success message (you can implement toast notification here)
    console.log(`${product.name} added to cart!`);
  };

  // Add to wishlist functionality
  const handleAddToWishlist = (product) => {
    const isAlreadyInWishlist = wishlistItems.some(item => item.id === product.id);
    
    if (!isAlreadyInWishlist) {
      const updatedWishlist = [...wishlistItems, product];
      setWishlistItems(updatedWishlist);
      setWishlistCount(updatedWishlist.length);
      localStorage.setItem('styleetmode-wishlist', JSON.stringify(updatedWishlist));
      
      console.log(`${product.name} added to wishlist!`);
    } else {
      // Remove from wishlist
      const updatedWishlist = wishlistItems.filter(item => item.id !== product.id);
      setWishlistItems(updatedWishlist);
      setWishlistCount(updatedWishlist.length);
      localStorage.setItem('styleetmode-wishlist', JSON.stringify(updatedWishlist));
      
      console.log(`${product.name} removed from wishlist!`);
    }
  };

  // Quick view functionality (placeholder)
  const handleQuickView = (product) => {
    // This would open a modal or drawer with product details
    console.log('Quick view for:', product.name);
    // For now, we'll just log it. In a real implementation, 
    // you'd show a modal with product details
  };

  return (
    <div className="App">
      <BrowserRouter>
        <Header 
          language={language}
          onLanguageChange={handleLanguageChange}
          cartCount={cartCount}
          wishlistCount={wishlistCount}
        />
        
        <main className="main-content">
          <Routes>
            <Route 
              path="/" 
              element={
                <HomePage 
                  language={language}
                  onAddToCart={handleAddToCart}
                  onAddToWishlist={handleAddToWishlist}
                  onQuickView={handleQuickView}
                />
              } 
            />
            
            <Route 
              path="/category/:slug" 
              element={
                <CategoryPage 
                  language={language}
                  onAddToCart={handleAddToCart}
                  onAddToWishlist={handleAddToWishlist}
                  onQuickView={handleQuickView}
                />
              } 
            />
            
            <Route 
              path="/promotions" 
              element={
                <CategoryPage 
                  language={language}
                  onAddToCart={handleAddToCart}
                  onAddToWishlist={handleAddToWishlist}
                  onQuickView={handleQuickView}
                />
              } 
            />

            {/* Footer pages routes */}
            <Route 
              path="/about" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/our-story" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/careers" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/blog" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/contact" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/faq" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/size-guide" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/return-policy" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/terms" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/privacy" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/legal" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/cookies" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/shipping" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/payments" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/loyalty" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/gift-card" 
              element={<FooterPages language={language} />} 
            />
            
            {/* Account pages (placeholders) */}
            <Route 
              path="/account" 
              element={<FooterPages language={language} />} 
            />
            <Route 
              path="/cart" 
              element={<FooterPages language={language} />} 
            />
            
            {/* Catch-all route */}
            <Route 
              path="*" 
              element={<FooterPages language={language} />} 
            />
          </Routes>
        </main>

        <Footer language={language} />
      </BrowserRouter>
    </div>
  );
};

export default App;