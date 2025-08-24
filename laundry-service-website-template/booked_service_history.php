<?php
session_start();
include "config.php";

$user_id = $_SESSION['user']['id'];

$select = "SELECT * FROM service_order where `user_id`=$user_id";

$select_run = mysqli_query($conn, $select);

// Fetch the results into an associative array
$results = mysqli_fetch_assoc($select_run);

// Check if there are no results
if (!$results) {
    // No results found, set a flag to indicate this
    $noResults = true;
}

include "header.php";
?>
<script>
    // Check if the PHP flag indicates no results
    <?php if (isset($noResults) && $noResults): ?>
        // Display a Toastr popup indicating no results
        toastr.error('Your did not Booked any Service!', 'Empty Results');
    <?php endif; ?>
</script>

  <style>

.history-page {
  background-color: #fff;
  width: 100%;
  height: 100%;
}

.history-page__title {
  font-size: large;
}

hr {
  color: #b4b3b3;
}

.search {
  margin: auto;
  display: flex;
  justify-content: start;
  align-items: center;
  width: 75%;
  border: 1px solid #000;
  border-radius: 20px;
  padding: 1px;
  margin-bottom: 10px;
}

.search__icon-background {
  display: flex;
  justify-content: center;
  border: none;
  margin: 0 5px;
}

.search__icon {
  color: #000;
  font-size: 25px;
}

.search__input-box {
  font-size: 100%;
  border: none;
  width: 90%;
}

input[type='search']::-webkit-search-decoration,
input[type='search']::-webkit-search-cancel-button,
input[type='search']::-webkit-search-results-button,
input[type='search']::-webkit-search-results-decoration {
  -webkit-appearance: none;
}

.search__input-box:focus {
  outline: none;
}

.purchase {
  display: flex;
}

.purchase__icon-background {
  align-self: center;
  margin: 10px;
  border-radius: 35px;
  display: flex;
  background-color: #c0df85;
}

.purchase__icon {
  padding: 10px;
  font-size: 50px;
  color: #fff;
}

.purchase__info {
  margin: auto 0;
}

.purchase__title,
.purchase__date {
  margin: 0;
}

.purchase__date {
  padding: 3px 0 10px 0;
  font-size: small;
  color: #808080;
}

.purchase__price {
  align-self: center;
  margin-left: auto;
}

.purchase__details-btn {
  background-color: #fff;
  padding: 3px 10px;
  border: solid 1px #000;
  transition: ease-in-out 0.2s;
}

.purchase__details-btn:hover {
  background-color: #c0df85;
  color: #fff;
  cursor: pointer;
  border: solid 1px #c0df85;
}

@media (min-width: 750px) {
  .history-page {
    width: 750px;
  }
}

.not-found-message {
    text-align: center;
    font-size: 35px;   
    color: red;        
    margin-top: 20px;
}

  </style>
 <!-- Page Header Start -->
 <div class="page-header container-fluid bg-secondary pt-2 pt-lg-5 pb-2 mb-5" style="margin-top: -50px;">
    <div class="container py-5">
        <div class="row align-items-center py-4">
            <div class="col-md-6 text-center text-md-left">
                <h1 class="mb-4 mb-md-0 text-white">Booked Service History</h1>
            </div>
            <div class="col-md-6 text-center text-md-right">
                <div class="d-inline-flex align-items-center">
                    <a class="btn text-white" href="index.php">Home</a>
                    <i class="fas fa-angle-right text-white"></i>
                    <a class="btn text-white disabled" href="">Booked Service History</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header Start -->

<div style="display: flex; justify-content: center; align-items: center;">

  <div class="history-page">
      <div class="search">
        <div class="search__icon-background">
          <span
            class="iconify search__icon"
            data-inline="false"
            data-icon="ant-design:search-outlined"
          ></span>
        </div>
        <input class="search__input-box" type="search" placeholder="Search Products" autofocus/>
    </div>
    <hr>  
      <div class="history-page__purchases"></div>
      <hr>
    </div>
</div>

    <br><br>
    <script src="https://code.iconify.design/1/1.0.3/iconify.min.js"></script>


<script>
    const purchaseData = [
        
        <?php $i = 1;
while ($row = mysqli_fetch_assoc($select_run)) { ?>
{
  productid: <?php echo $row["service id"] ?>,
  name: '<?php echo $row["title"] ?>',
  date: 'Quantity: <?php echo $row["Total_Items"] ?> <br> Status: <?php echo $row["status"] ?> <br> Pick Up Location: <?php echo $row["pick_up_location"] ?> <br> Drop Off Location: <?php echo $row["drop_off_location"] ?>',
  price: 'Price: <?php echo $row["price"] ?>',
  color: 'medium-spring-bud',
  icon: 'coffee',
},
<?php $i++;
} ?>
];

console.log('purchaseData:', purchaseData);
const purchases = document.querySelector('.history-page__purchases');
const searchInputBox = document.querySelector('.search__input-box');

function createIcon(icon) {
  const purchaseIcon = document.createElement('span');

  switch (icon) {
    case 'coffee':
      purchaseIcon.className = 'iconify purchase__icon purchase__icon--coffee';
      purchaseIcon.setAttribute('data-inline', 'false');
      purchaseIcon.style.fontSize = '100px';
      purchaseIcon.setAttribute('data-icon', 'map:laundry');
  }

  return purchaseIcon;
}

function createPurchaseIconBackground(icon) {
  const purchaseIconBackground = document.createElement('div');
  purchaseIconBackground.className = 'purchase__icon-background';

  const purchaseIcon = createIcon(icon);

  purchaseIconBackground.appendChild(purchaseIcon);
  return purchaseIconBackground;
}

function createPurchaseInfo(name, date, productid) {
    console.log('Creating purchase info for productid:', productid);
    
  const purchaseInfo = document.createElement('div');
  purchaseInfo.className = 'purchase__info';

  const purchaseTitle = document.createElement('p');
  purchaseTitle.className = 'purchase__title';
  purchaseTitle.innerHTML = name;

  const purchaseDate = document.createElement('p');
  purchaseDate.className = 'purchase__date';
  purchaseDate.innerHTML = date;

  const purchaseDetailsBtn = document.createElement('button');
  purchaseDetailsBtn.className = 'purchase__details-btn';
  purchaseDetailsBtn.innerHTML = 'Details';

  // Add a click event handler to the button
  purchaseDetailsBtn.addEventListener('click', () => {
    // Redirect to the product detail page using the product ID
    window.location.href = 'servicedetail.php?id=' + productid; 
  });

  purchaseInfo.appendChild(purchaseTitle);
  purchaseInfo.appendChild(purchaseDate);
  purchaseInfo.appendChild(purchaseDetailsBtn);
  return purchaseInfo;
}

function createPurchasePrice(price) {
  const purchasePrice = document.createElement('p');
  purchasePrice.className = 'purchase__price';
  purchasePrice.innerHTML = price;
  return purchasePrice;
}

function hasPurchasesListChanged(purchasesArr) {
  const purchaseNameList = purchasesArr
    .map((purchase) => purchase.name)
    .join('');
  const currentPurchaseTitleDivs = document.querySelectorAll(
    '.purchase__title',
  );
  const currentPurchaseTitles = [];
  for (let i = 0; i < currentPurchaseTitleDivs.length; i++) {
    currentPurchaseTitles.push(currentPurchaseTitleDivs[i].innerText);
  }
  return currentPurchaseTitles.join('') !== purchaseNameList;
}

function createHistoryPagePurchases(purchasesArr) {
        purchases.innerHTML = '';

        if (purchasesArr.length === 0) {
        const notFoundMessage = document.createElement('p');
        notFoundMessage.className = 'not-found-message';
        notFoundMessage.textContent = 'Not Found!'; // Customize the message as needed
        purchases.appendChild(notFoundMessage);
        return;
        }

        for (let i = 0; i < purchasesArr.length; i++) {
            const { name, date, price, icon, productid } = purchasesArr[i];
            const purchase = document.createElement('div');
            purchase.className = 'purchase';

            const purchaseIconBackground = createPurchaseIconBackground(icon);

            const purchaseInfo = createPurchaseInfo(name, date, productid);

            const purchasePrice = createPurchasePrice(price);

            purchase.appendChild(purchaseIconBackground);
            purchase.appendChild(purchaseInfo);
            purchase.appendChild(purchasePrice);

            purchases.appendChild(purchase);

            // Add line breaks after each product
            if (i < purchasesArr.length - 1) {
                for (let j = 0; j < 1; j++) {
                    const lineBreak = document.createElement('hr');
                    purchases.appendChild(lineBreak);
                }
            }
        }
    }

function createSearchResults(e) {
  const searchInput = e.target.value.toLowerCase().replace(/\s/g, '');
  // switch to a filter
  const searchResults = purchaseData.filter((purchase) => {
    const purchaseName = purchase.name
      .toLowerCase()
      .replace(/\s/g, '')
      .slice(0, searchInput.length);
    return searchInput === purchaseName;
  });
  if (searchInput === '') {
    createHistoryPagePurchases(purchaseData);
  } else if (hasPurchasesListChanged(searchResults)) {
    createHistoryPagePurchases(searchResults);
  }
}

createHistoryPagePurchases(purchaseData);

searchInputBox.addEventListener('keyup', createSearchResults);

</script>

<?php
include "footer.php";
?>