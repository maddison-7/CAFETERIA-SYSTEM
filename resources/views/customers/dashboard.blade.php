@extends('layouts.admin')

@section('content')

<div x-data="cart()">

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-success mb-2">Customer menu</span>
        <h1 class="h3 mb-1">Welcome, {{ Auth::user()->name }}</h1>
        <p class="text-muted mb-0">Choose available meals and track your cafeteria orders.</p>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="badge rounded-pill text-bg-light border px-3 py-2">
            <i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($loyaltyBalance) }} points
        </span>
        <button type="button" class="btn btn-gradient position-relative" data-bs-toggle="offcanvas" data-bs-target="#cartPanel">
            <i class="bi bi-cart3 me-2"></i>Cart
            <span x-show="count > 0" x-text="count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger"></span>
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger shadow-sm">
        {{ $errors->first() }}
    </div>
@endif

<div class="content-card overflow-hidden mb-4">
    <div class="row g-0 align-items-center">
        <div class="col-lg-4">
            <div style="min-height:230px;background:url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
        </div>
        <div class="col-lg-8">
            <div class="card-body">
                <h4 class="fw-bold mb-2">Fresh meals ready to order</h4>
                <p class="text-muted mb-0">Add items to your cart, then place one order for everything at once.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        @if($personalPicks->isNotEmpty())
            <div class="content-card mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-stars text-warning me-1"></i>Recommended for You</h5>
                    <div class="row g-3">
                        @foreach($personalPicks as $food)
                            @include('customers.partials.food-card', ['food' => $food])
                        @endforeach
                    </div>
                </div>
            </div>
        @elseif($trending->isNotEmpty())
            <div class="content-card mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-danger me-1"></i>Trending This Week</h5>
                    <div class="row g-3">
                        @foreach($trending as $food)
                            @include('customers.partials.food-card', ['food' => $food])
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="content-card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Available Food Items</h5>

                @if($foods->isEmpty())
                    <div class="empty-state">
                        <i class="bi bi-cup-hot fs-1 text-success"></i>
                        <h5 class="mt-3 mb-1">No food available right now</h5>
                        <p class="text-muted mb-0">Please check again later when the cafeteria updates the menu.</p>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($foods as $food)
                            @include('customers.partials.food-card', ['food' => $food])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="content-card mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Meal Plan</h5>

                @if($subscription)
                    <div class="d-flex justify-content-between align-items-center border rounded-3 p-3">
                        <div>
                            <strong>{{ $subscription->mealPlan->name }}</strong>
                            <div class="text-muted small">{{ $subscription->credits_remaining }} meal(s) remaining · renews {{ $subscription->renews_at?->format('Y-m-d') }}</div>
                        </div>
                        <form action="{{ route('customer.meal-plan-subscriptions.renew', $subscription) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-dark btn-sm rounded-pill px-3">Renew</button>
                        </form>
                    </div>
                @elseif($mealPlans->isEmpty())
                    <p class="text-muted mb-0 small">No meal plans available right now.</p>
                @else
                    @foreach($mealPlans as $plan)
                        <div class="d-flex justify-content-between align-items-center border rounded-3 p-3 mb-2">
                            <div>
                                <strong>{{ $plan->name }}</strong>
                                <div class="text-muted small">{{ $plan->meal_credits }} meals · TZS {{ number_format($plan->price, 2) }} / {{ $plan->duration_days }} days</div>
                            </div>
                            <form action="{{ route('customer.meal-plans.subscribe', $plan) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-gradient btn-sm">Subscribe</button>
                            </form>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="content-card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">My Orders</h5>

                @if($orders->isEmpty())
                    <div class="empty-state">
                        <i class="bi bi-receipt fs-1 text-warning"></i>
                        <h5 class="mt-3 mb-1">No orders yet</h5>
                        <p class="text-muted mb-0">Your placed orders will appear here.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>
                                            <strong>#{{ $order->id }}</strong>
                                            <div class="text-muted small">{{ $order->created_at?->format('Y-m-d') }}</div>
                                        </td>
                                        <td>TZS {{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            @if(strtolower($order->status) === 'confirmed')
                                                <span class="badge rounded-pill text-bg-success">Confirmed</span>
                                            @else
                                                <span class="badge rounded-pill text-bg-warning">{{ $order->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(strtolower($order->status) === 'confirmed')
                                                <a href="{{ route('customer.orders.receipt', $order) }}" class="btn btn-gradient btn-sm">
                                                    <i class="bi bi-download me-1"></i>Ticket
                                                </a>
                                            @elseif(strtolower($order->status) === 'paid')
                                                <a href="{{ route('customer.orders.receipt', $order) }}" class="btn btn-gradient btn-sm">
                                                    <i class="bi bi-download me-1"></i>Receipt
                                                </a>
                                            @elseif(strtolower($order->status) === 'pending')
                                                <a href="{{ route('customer.orders.pay', $order) }}" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-phone me-1"></i>Pay
                                                </a>
                                            @else
                                                <span class="text-muted small">After confirmation</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="cartPanel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title fw-bold">Your Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <template x-if="count === 0">
            <div class="empty-state">
                <i class="bi bi-cart fs-1 text-success"></i>
                <h6 class="mt-3 mb-1">Your cart is empty</h6>
                <p class="text-muted mb-0 small">Add items from the menu to get started.</p>
            </div>
        </template>

        <template x-for="item in Object.values(items)" :key="item.id">
            <div class="d-flex align-items-center justify-content-between border-bottom py-3">
                <div>
                    <div class="fw-bold" x-text="item.name"></div>
                    <div class="text-muted small">TZS <span x-text="item.price.toLocaleString()"></span> each</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-dark btn-sm" @click="decrement(item.id)">-</button>
                    <span x-text="item.quantity" class="fw-bold"></span>
                    <button type="button" class="btn btn-outline-dark btn-sm" @click="increment(item.id)" :disabled="item.quantity >= item.max">+</button>
                    <button type="button" class="btn btn-outline-danger btn-sm ms-2" @click="remove(item.id)"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </template>

        <div class="mt-auto pt-3">
            <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                <span>Estimated Total</span>
                <span>TZS <span x-text="total.toLocaleString()"></span></span>
            </div>

            <form action="{{ route('customer.orders.store') }}" method="POST">
                @csrf
                <template x-for="(item, index) in Object.values(items)" :key="item.id">
                    <span>
                        <input type="hidden" :name="`items[${index}][food_item_id]`" :value="item.id">
                        <input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity">
                    </span>
                </template>

                @if($subscription && $subscription->isUsable())
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="use_meal_plan" value="1" id="useMealPlan">
                        <label class="form-check-label small" for="useMealPlan">Use my meal plan ({{ $subscription->credits_remaining }} left) instead of paying</label>
                    </div>
                @endif

                <div class="mb-2">
                    <input type="text" name="coupon_code" class="form-control form-control-sm text-uppercase" placeholder="Coupon code (optional)">
                </div>

                @if($loyaltyBalance > 0)
                    <div class="mb-3">
                        <input type="number" name="redeem_points" class="form-control form-control-sm" min="0" max="{{ $loyaltyBalance }}" placeholder="Redeem points (you have {{ $loyaltyBalance }})">
                    </div>
                @endif

                <button type="submit" class="btn btn-gradient w-100" :disabled="count === 0">
                    <i class="bi bi-check2-circle me-2"></i>Place Order
                </button>
            </form>
        </div>
    </div>
</div>

</div>

@endsection

@push('scripts')
<script>
    function cart() {
        return {
            items: {},
            add(id, name, price, max, qty) {
                qty = Math.max(1, Math.min(parseInt(qty || 1, 10), max));

                if (this.items[id]) {
                    this.items[id].quantity = Math.min(this.items[id].quantity + qty, max);
                } else {
                    this.items[id] = { id, name, price, quantity: qty, max };
                }
            },
            increment(id) {
                if (this.items[id].quantity < this.items[id].max) {
                    this.items[id].quantity++;
                }
            },
            decrement(id) {
                if (this.items[id].quantity > 1) {
                    this.items[id].quantity--;
                } else {
                    this.remove(id);
                }
            },
            remove(id) {
                delete this.items[id];
            },
            get total() {
                return Object.values(this.items).reduce((sum, i) => sum + i.price * i.quantity, 0);
            },
            get count() {
                return Object.values(this.items).reduce((sum, i) => sum + i.quantity, 0);
            },
        };
    }
</script>
@endpush
