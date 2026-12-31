
                <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="{{ $delay }}">
                    <div class="product-card">
                        <div class="product-image-container">
                            <img src="{{ asset('storage/'.$p->gambar) }}" 
                                 class="product-image" 
                                 alt="{{ $p->nama }}"
                                 onerror="this.onerror=null; this.src='https://placehold.co/500x500?text=Product'">
                            <div class="product-badge">
                                {{ ucfirst($p->kondisi) }}
                            </div>
                        </div>
                        
                        <div class="product-body">
                            <div class="product-meta">
                                <span class="product-category">{{ $p->category->nama }}</span>
                                <span class="product-size">{{ $p->ukuran }}</span>
                            </div>
                            
                            <h5 class="product-title">{{ $p->nama }}</h5>
                            
                            <div class="product-price">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </div>
                            
                            <div class="product-actions">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('produk.show', $p) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-eye me-2"></i>View Details
                                    </a>
                                    @auth
                                    @if ($p->stok > 0)
                                    <form method="POST" action="{{ route('cart.add', $p) }}" class="d-grid">@csrf
                                        <button class="btn btn-primary"><i class="fas fa-shopping-cart me-2"></i>Add to Cart</button>
                                    </form>
                                    @else
                                    <button class="btn btn-secondary" disabled>Stok habis</button>
                                    @endif
                                    @else
                                    <a href="{{ route('login') }}" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Buy
                                    </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                