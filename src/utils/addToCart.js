export function handleButtonAddToCart() {

  const addToCartButtons = document.querySelectorAll('.add_to_cart_button')

  addToCartButtons.forEach(button => {
    button.addEventListener('click', e => {
      const productID = button.getAttribute('value')
      if (!productID) return
      addToCart(
        productID,
        ({ success, data }) => {
          if (!success) return appendSuccessAddToCart(button, 'Up! An error has occurred.')
          updateCartQtyIcon(data.count)
          appendSuccessAddToCart(button, 'product added to cart.')
        },
        error => {
          appendSuccessAddToCart(button, 'Up! An error has occurred.')
        }
      )

    })
  })


}


function addToCart(productID, successCallback, errorCallback) {
  const formdata = new FormData()
  formdata.append("nonce", wpCredentials.security)
  formdata.append("action", "add_to_cart")
  formdata.append("product_id", productID)

  fetch(wpCredentials.url, {
    method: 'POST',
    body: formdata,
  })
    .then((response) => response.json())
    .then(successCallback)
    .catch(errorCallback)
}


function updateCartQtyIcon(qty = 0) {
  const qtyContainer = document.querySelector('.cart-counter')
  if (!qtyContainer) return
  qtyContainer.innerHTML = qty
}


function appendSuccessAddToCart(button, message) {
  const parent = button.parentElement
  const small = document.createElement('small')
  small.innerText = message
  parent.appendChild(small)

  setTimeout(() => {
    parent.removeChild(small)
  }, 2000)
}