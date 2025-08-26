function loadKey() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', '/stripe-public-key', false);
    let key;
    xhr.onreadystatechange = function () {
        if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
            key = xhr.responseText;
        }
    };
    xhr.send();
    return key;
}

const stripe = Stripe(loadKey());
let elements;

document.querySelector("#payment-form").addEventListener("submit", handleSubmit);

document.getElementById("data-form").addEventListener("submit", function(event) {
    event.preventDefault();
    let payNowButton = document.getElementById("submit");
    payNowButton.className = payNowButton.className.replace(/\bhidden\b/, '');
    let payButton = document.getElementById("first-pay-btn");
    payButton.className += " hidden";
    payButton.style.display = "none";
    createPaymentIntent();
});

async function createPaymentIntent() {
    let name = document.querySelector("#name").value;
    let email = document.querySelector("#email").value;
    let invoiceId = document.querySelector("#invoice-id").value;
    let amount = parseFloat(document.querySelector("#invoice-amount").value);
    
    const response = await fetch("/create-payment-intent", {
        method: "POST",
        headers: { 
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ name, email, amount, invoiceId }),
    });
    
    const { clientSecret, intentId } = await response.json();
    window.intentId = intentId;
    
    const appearance = {
        theme: 'stripe',
    };
    
    elements = stripe.elements({ appearance, clientSecret });
    
    const paymentElementOptions = {
        layout: "accordion",
    };
    
    const paymentElement = elements.create("payment", paymentElementOptions);
    paymentElement.mount("#payment-element");
}

async function checkStatus() {
    const clientSecret = new URLSearchParams(window.location.search).get(
        "payment_intent_client_secret"
    );
    
    if (!clientSecret) {
        setErrorState();
        return;
    }

    const { paymentIntent } = await stripe.retrievePaymentIntent(clientSecret);
    
    const response = await fetch("/complete-payment", {
        method: "POST",
        headers: { 
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ 
            intentId: new URLSearchParams(window.location.search).get("payment_intent") 
        }),
    });
}

async function handleSubmit(e) {
    e.preventDefault();
    setLoading(true);
    
    const { error } = await stripe.confirmPayment({
        elements,
        confirmParams: {
            return_url: `${window.location.protocol}//${window.location.host}?status=finished`,
        },
    });

    if (error.type === "card_error" || error.type === "validation_error") {
        showMessage(error.message);
    } else {
        showMessage("An unexpected error occurred.");
    }

    setLoading(false);
}

// UI Helper Functions
function showMessage(messageText) {
    const messageContainer = document.querySelector("#payment-message");
    messageContainer.classList.remove("hidden");
    messageContainer.textContent = messageText;

    setTimeout(function () {
        messageContainer.classList.add("hidden");
        messageContainer.textContent = "";
    }, 4000);
}

function setLoading(isLoading) {
    if (isLoading) {
        document.querySelector("#submit").disabled = true;
        document.querySelector("#spinner").classList.remove("hidden");
        document.querySelector("#button-text").classList.add("hidden");
    } else {
        document.querySelector("#submit").disabled = false;
        document.querySelector("#spinner").classList.add("hidden");
        document.querySelector("#button-text").classList.remove("hidden");
    }
}

function showSuccessBox() {
    document.querySelector("#success-box").style.display = "flex";
}

// Initialize status check on page load
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get("status") != null) {
        checkStatus();
        showSuccessBox();
        setTimeout(() => {
            window.location.href = `${window.location.protocol}//${window.location.host}/`;
        }, 10000);
    }
});