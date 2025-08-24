-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 24, 2025 at 03:46 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laundary`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `title` varchar(1000) NOT NULL,
  `descripition` varchar(2000) NOT NULL,
  `img` varchar(2000) NOT NULL,
  `price` int(11) NOT NULL,
  `brand` varchar(1000) NOT NULL,
  `weight` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `title`, `descripition`, `img`, `price`, `brand`, `weight`, `quantity`, `user`) VALUES
(61, 'SparkleClean', 'Experience the ultimate cleaning power with SparkleClean Power Detergent. Formulated with advanced stain-fighting technology, this detergent effectively removes tough stains and leaves your clothes fresh and clean. Suitable for both machine and handwashing, it provides exceptional results even in cold water.', 'SparkleCleanDetergant.jpg', 350, 'Sparkle', 2, 5, 9),
(63, 'SpotErase Advanced Stain Remover', 'Bid farewell to stubborn stains with SpotErase Advanced Stain Remover. Specially formulated with powerful stain-fighting agents, it effectively eliminates a wide range of tough stains, including coffee, wine, grease, and more. Its fast-acting formula deeply penetrates fabric fibers, lifting stains and restoring your clothes to their pristine condition.', 'StainMaster.jpg', 800, 'StainMaster', 750, 10, 9),
(64, 'FreshGuard Laundry Bags Set of 3 (small, medium, large)', 'Keep your laundry organized and protected with FreshGuard Laundry Bags. These durable and breathable bags are designed to keep your clothes separate during the washing process, preventing tangling, snags, and damage. With a secure drawstring closure, they make laundry sorting and transportation a breeze. Available in a set of three different sizes for your convenience.', 'LaundryBags.jpg', 500, 'LaundryPro', 300, 1, 9),
(65, 'FreshGlide Laundry Baskets', 'Make laundry day a breeze with FreshGlide Laundry Baskets. These spacious and sturdy baskets offer a convenient and stylish solution for collecting and transporting your laundry. The ergonomic handles ensure comfortable grip and easy maneuverability. With a ventilated design, they allow for airflow, preventing musty odors. Available in different colors to suit your preference and home decor.', 'LaundryBaskets.jpg', 1500, 'HomeCrate', 2, 1, 9),
(66, 'FlexiDry Laundry Drying Rack', 'Efficiently dry your laundry with the FlexiDry Laundry Drying Rack. This versatile and sturdy rack offers ample space for hanging clothes, allowing them to air dry naturally. Its adjustable design accommodates various clothing items, from shirts and pants to delicates and towels. The foldable feature makes it convenient for storage when not in use, making it an essential tool for any laundry room or space.', 'LaundryDryingRack.jpg', 3000, 'DryPro', 3, 1, 9);

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `message` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`id`, `name`, `email`, `subject`, `message`) VALUES
(1, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', ''),
(2, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', ''),
(3, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', 'kmjnhbv'),
(4, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'hello i have a problem', 'i cant order anything in your site whats the problem?'),
(5, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'hello i have a problem', 'i cant order anything in your site whats the problem?'),
(6, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'hello i have a problem', 'i cant order anything in your site whats the problem?'),
(7, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', '\r\nnbhgv'),
(8, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', '\r\nnbhgv'),
(9, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', '\r\nnbhgv'),
(10, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', 'jnhbgv'),
(11, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', 'jnhbgv'),
(12, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', 'jnhbgv'),
(13, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', 'jnhbgv'),
(14, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', '\r\njnhbgvf'),
(15, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', '\r\njnhbgvf'),
(16, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', '\r\njnhbgvf'),
(17, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', '\r\njnhbgvf'),
(18, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'hbgvfcd', 'bhgvfcd'),
(19, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', 'hgvf'),
(20, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', 'jnhbgv'),
(21, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', ''),
(22, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', ''),
(23, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'fun zone', 'jnhygbtvfcdfvgbh n hbgvfcdxs bnh'),
(24, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'masla hai yarrrr', 'webiste nahi chal rahi 😂'),
(25, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'masla hai yarrrr', 'webiste nahi chal rahi 😂'),
(26, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'Hello', 'Hello hi how are you'),
(27, 'Abdul Rehman', 'rehmanabdul1445@gmail.com', 'hello', 'hi how are you');

-- --------------------------------------------------------

--
-- Table structure for table `laundaryproducts`
--

CREATE TABLE `laundaryproducts` (
  `id` int(11) NOT NULL,
  `Title` varchar(500) NOT NULL,
  `Descripition` varchar(2000) NOT NULL,
  `Price` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `img` varchar(2000) NOT NULL,
  `img2` mediumtext NOT NULL,
  `img3` mediumtext NOT NULL,
  `brand` varchar(250) NOT NULL,
  `category` varchar(250) NOT NULL,
  `weight` int(11) NOT NULL,
  `is_available` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `laundaryproducts`
--

INSERT INTO `laundaryproducts` (`id`, `Title`, `Descripition`, `Price`, `Quantity`, `img`, `img2`, `img3`, `brand`, `category`, `weight`, `is_available`) VALUES
(11, 'FreshGuard', 'Keep your laundry organized and protected with FreshGuard Laundry Bags. These durable and breathable bags are designed to keep your clothes separate during the washing process, preventing tangling, snags, and damage. With a secure drawstring closure, they make laundry sorting and transportation a breeze. Available in a set of three different sizes for your convenience.', 500, 300, 'LaundryBags.jpg', 'LaundryBags1.jpg', 'LaundryBags2.jpg', 'LaundryPro', 'Laundary', 300, 'available'),
(12, 'PremiumFlex', 'Organize your wardrobe with elegance using PremiumFlex Clothing Hangers. These high-quality hangers are designed to provide optimal support and maintain the shape of your garments. With a sleek and slim profile, they maximize closet space, while the non-slip coating ensures that your clothes stay in place. The durable construction makes them suitable for a wide range of clothing items, from shirts and dresses to jackets and coats.', 500, 1000, 'Hangers3.jpg', 'Hangers1.jpg', 'Hangers2.jpg', 'ClosetMasters', 'Hangers', 70, 'available'),
(13, 'FreshGlide', 'Make laundry day a breeze with FreshGlide Laundry Baskets. These spacious and sturdy baskets offer a convenient and stylish solution for collecting and transporting your laundry. The ergonomic handles ensure comfortable grip and easy maneuverability. With a ventilated design, they allow for airflow, preventing musty odors. Available in different colors to suit your preference and home decor.', 1500, 150, 'LaundryBaskets.jpg', 'LaundryBaskets2.jpg', 'LaundryBaskets1.jpg', 'HomeCrate', 'Laundary', 2, 'available'),
(14, 'FreshGlow', 'Experience the freshness and softness of your laundry with FreshGlow Dryer Sheets. These scented dryer sheets are designed to reduce static cling and leave your clothes smelling delightful. They also help to minimize wrinkles, making ironing easier. Toss a sheet into the dryer with your laundry for a burst of fragrance and a touch of extra care.', 350, 89, 'SoftScents.jpg', 'dryersheets1.jpg', 'dryersheets2.jpg', 'SoftScents', 'Dryer', 200, 'available'),
(15, 'Comfort', 'Indulge your senses and treat your fabrics with Comfort SilkSoft Fabric Conditioner. This luxurious conditioner infuses your clothes with a silky softness, making them feel smooth and comfortable against your skin. It helps reduce wrinkles and static cling while imparting a delightful and long-lasting fragrance. Enjoy the ultimate freshness and pampering experience with every wash.', 1800, 65, 'FabricConditioner.jpg', 'ComfortFabricConditioner.jpg', 'ComfortFabricConditioner1.jpg', 'Comfort', 'Fabric', 1, 'available'),
(16, 'FlexiDry', 'Efficiently dry your laundry with the FlexiDry Laundry Drying Rack. This versatile and sturdy rack offers ample space for hanging clothes, allowing them to air dry naturally. Its adjustable design accommodates various clothing items, from shirts and pants to delicates and towels. The foldable feature makes it convenient for storage when not in use, making it an essential tool for any laundry room or space.', 3000, 35, 'LaundryDryingRack.jpg', '1.jfif', 'LaundryDryingRack1.jpg', 'DryPro', 'Laundary', 3, 'available'),
(17, 'StainBuster', 'Conquer tough stains with the StainBuster Laundry Stain Brush. This specially designed brush features firm bristles that effectively target and loosen stubborn stains on fabrics. With its ergonomic handle, it provides a comfortable grip and allows for precise scrubbing. Perfect for pre-treating stains before laundering, it helps you achieve cleaner and fresher clothes with ease.', 150, 300, 'LaundryStainBrush.jpg', 'LaundryStainBrush1.jpg', 'LaundryStainBrush2.jpg', 'StainMaster', 'Stain', 100, 'available'),
(18, 'Downy', 'Achieve wrinkle-free perfection with Downy Wrinkle Release Spray. This convenient spray provides an easy and effective solution for reducing wrinkles in your clothes. Simply spray the formula onto your garments, tug and smooth the fabric, and watch the wrinkles disappear. Enjoy fresh-looking clothes without the need for ironing, making it perfect for home or on-the-go use.', 1400, 150, 'LaundryWrinkleSpray.jpg', 'DownyWrinkleReleaseSpray1.jpg', 'DownyWrinkleReleaseSpray.jpg', 'Downy', 'Wrinkle', 550, 'available'),
(19, 'FreshShield', 'Protect your delicate garments with FreshShield Laundry Wraps. These specialized wraps provide an extra layer of care for your delicates, ensuring they stay safe and secure during the washing and drying process. The soft and breathable fabric gently envelops your items, preventing tangling, snags, and damage. Conveniently reusable, they are perfect for preserving the quality and longevity of your delicate clothing.', 250, 150, 'LaundryWraps.jpg', 'LaundryWraps1.jpg', 'LaundryWraps2.jpg', 'GuardPro', 'Laundary', 100, 'available'),
(20, 'Shout', 'Protect your clothes from color bleeding with Shout Color Catcher Sheets. These innovative sheets help prevent color transfer during the laundry process, allowing you to wash mixed colors with confidence. The unique design of these sheets absorbs and traps loose dyes, preventing them from redepositing onto other garments. Say goodbye to color mishaps and enjoy vibrant, fresh-looking clothes with every wash.', 400, 300, 'ShoutColorCatcher.jpg', 'ShoutColorCatcherSheets.jpg', 'ShoutColorCatcherSheets1.jpg', 'Shout', 'Color', 120, 'available'),
(21, 'Febreze', 'Say goodbye to stubborn odors with Febreze Laundry Odor Eliminator. This powerful formula is specially designed to tackle and eliminate tough odors that can linger on your clothes, leaving them smelling fresh and clean. Simply add it to your laundry during the wash cycle to enjoy long-lasting freshness. Revitalize your garments with the pleasant scent and confidence of odor-free laundry.', 850, 55, 'Febreze.jpg', 'FebrezeLaundryOdorEliminator1.jpg', 'FebrezeLaundryOdorEliminator.jpg', 'Febreze', 'Odor', 850, 'available'),
(22, 'Seventh', 'Effortlessly tackle stubborn stains with Seventh Generation Laundry Spot Treatment. This powerful formula is specially formulated to target and remove tough stains, such as grease, oil, grass, and more. Its plant-based ingredients work effectively on various fabrics, ensuring thorough stain removal without the use of harsh chemicals. Restore the beauty of your clothes with this eco-friendly spot treatment.', 1500, 80, 'LaundrySpotTreatment.jpg', 'SeventhGenerationLaundrySpotTreatment.jpg', 'SeventhGenerationLaundrySpotTreatment1.jpg', 'Laundry', 'Laundry', 400, 'available'),
(23, 'ProIron', 'Achieve smooth and wrinkle-free clothes with the ProIron Ironing Board. This sturdy and adjustable ironing board provides a stable surface for efficient ironing. Its ergonomic design includes a spacious ironing surface, a heat-resistant iron rest, and adjustable height settings to suit your comfort. With its durable construction, it offers reliable support for all your ironing needs.', 8000, 55, 'IroningBoard.jpg', '19.jpg', 'IroningBoard1.jpg', 'IronPro', 'Ironing', 6, 'available'),
(24, 'Kershaws', 'Achieve crisp and well-defined fabrics with Kershaws Laundry Starch. This premium starch provides the perfect finishing touch for your clothes, enhancing their appearance and leaving them with a professional look. Its easy-to-use formula allows for controlled application, helping to stiffen fabrics and reduce wrinkles. Experience the classic and timeless appeal of perfectly starched garments with Kershaws Laundry Starch.', 800, 120, 'LaundryStarch.jpg', 'KershawsLaundryStarch.jpg', 'KershawsLaundryStarch1.jpg', 'Kershaws', 'Laundry', 450, 'available'),
(25, 'LintMaster', 'Say goodbye to lint and pet hair with the LintMaster Lint Roller. This versatile and easy-to-use roller is designed to effectively remove lint, dust, and fuzz from clothing, upholstery, and other surfaces. With its adhesive sheets, it effortlessly picks up unwanted particles, leaving your garments looking clean and presentable. Keep your clothes and fabrics looking fresh and lint-free with the LintMaster Lint Roller.', 200, 500, 'LintRoller.jpg', 'LintRoller1.jpg', 'LintRoller2.jpg', 'LintMaster', 'Lint', 100, 'available'),
(26, 'Downy', 'Elevate your laundry experience with Downy ScentBurst Laundry Scent Booster. This fragrance booster infuses your clothes with long-lasting freshness, adding a delightful burst of scent to every wash. Simply add it to your laundry along with your detergent to enjoy enhanced fragrance that lasts. Indulge in the irresistible and invigorating aroma that Downy ScentBurst brings to your fabrics.', 850, 300, 'LaundryScentBooster.jpg', '27.jfif', '28.jfif', 'Downy', 'Laundry Scent', 300, 'available'),
(27, 'Mollys', 'Experience the benefits of eco-friendly laundry with Mollys Suds Dryer Balls. These natural wool dryer balls are a sustainable alternative to traditional dryer sheets. They help reduce drying time, soften fabrics, and minimize wrinkles. With their gentle tumbling action, they also aid in reducing static cling. Add Mollys Suds Dryer Balls to your dryer for eco-conscious and effective laundry care.', 500, 150, 'DryerBalls.jpg', 'MollysSudsDryerBalls.jpg', 'MollysSudsDryerBalls1.jpg', 'Mollys', 'Dryer', 250, 'available'),
(28, 'Shout', 'Conquer tough stains with Shout Pre-Treat Laundry Stain Remover. This powerful formula is specially designed to target and remove stubborn stains before they even hit the wash. Its convenient trigger spray application allows for precise and easy application directly to the stain. Penetrate deep into fabric fibers and watch as Shout effectively lifts and eliminates even the most stubborn stains, ensuring your clothes come out clean and fresh.', 800, 300, 'LaundryPre-Treatment.jpg', '29.jfif', '30.jfif', 'Shout', 'Stain', 550, 'available'),
(29, 'Lysol', 'Ensure hygienically clean and fresh-smelling laundry with Lysol Laundry Sanitizer. This powerful sanitizer is specially formulated to kill 99.9% of bacteria and viruses that may be lingering on your clothes, even in cold water. Simply add it to your laundry during the wash cycle to provide an extra layer of protection and peace of mind. Lysol Laundry Sanitizer leaves your garments sanitized and smelling clean.', 1500, 55, 'LaundrySanitizer.jpg', '32.jfif', '33.jfif', 'Lysol', 'Laundry Sanitizer.', 1, 'available'),
(30, 'Krud Kutter Laundry Spot Remover', 'Say goodbye to stubborn spots and stains with Krud Kutter Laundry Spot Remover. This powerful formula is specially designed to target and remove tough stains from fabrics, leaving them clean and fresh. Its unique blend of stain-fighting ingredients penetrates deep into the fabric to lift and dissolve even the most stubborn marks. Enjoy spotless results with Krud Kutter Laundry Spot Remover.', 1500, 60, 'LaundrySpotRemover.jpg', '34.jfif', '35.jfif', 'Krud', ' Spot Remove', 550, 'available'),
(32, 'Oxi', 'When stains appear, you’re not always able to wash them out immediately. But if you have OxiClean™ Max Force™ Laundry Stain Remover Spray in the house, you can treat your family’s toughest stains with confidence.  Packed with five different stain fighting ingredients, it’s designed to help get out your toughest dried-in stains the first time—so you can get back to your life while OxiClean™ removes life’s mess from your clothes.', 2000, 55, '2.jpeg', '40.jfif', '41.jfif', 'Max', 'Stain remover', 12, 'avaiable'),
(33, 'stiff on spray starch', 'Laundry spray starch is a convenient and effective product designed to give garments a crisp, polished appearance. As an essential laundry aid, it is used primarily on cotton and linen fabrics to reduce wrinkles, enhance fabric stiffness, and make ironing easier. The spray starch is typically applied directly to the fabric before ironing, allowing the iron to glide smoothly while ensuring the creases stay intact throughout the day. Its non-sticky formula provides a professional finish, making clothes look well-maintained and wrinkle-free. Additionally, some spray starch products offer a fresh scent, leaving garments smelling pleasant and revitalized. This versatile laundry solution is a go-to for anyone seeking perfectly pressed and sharp-looking attire.', 451, 21, '4.jpg', '42.jfif', '43.jfif', 'Stiff', ' Laundry spray', 567, 'avaiable'),
(34, 'Ariel', 'Ariel original is designed for regular machine and hand wash. Ariel original offers legendary clean whether your challenge is tough stain or simply everyday soil. Brilliant stain removal in 1 wash. Grease cutting technology. Impeccable cleaning for both white and color garments with ariel’s color protection. Provides a fresh scent.', 1840, 30, '5.jpeg', '45.jfif', '46.jfif', 'Ariel', 'Detergent', 3, 'avaiable'),
(35, 'Surf', 'Surf Excel Quick Wash Tough Stain Removal With Just One Product Indias Premium Detergent Powder Its Xtra Cleaning Particles, Combines The Power Of Lemon Bleach To Make It A Perfect Wash Removes Various Tough Stains Such As Chocolate, Oil, Rasam, Curry, Soup, Ketchup And Beverages Handwash Use 2 Scoops Of Surf Excel Quick Wash, Machinewash Use 3 Scoops Of Surf Excel Quick Wash', 500, 400, '6.jpg', '47.jfif', '48.jfif', 'Surf', 'Detergent', 1, 'avaiable'),
(36, 'Softlan', 'Softlan Fabric Softener is a popular laundry product that enhances the softness and freshness of your clothes. With its advanced formula, Softlan provides long-lasting fragrance and reduces static cling. It makes ironing easier and leaves your garments feeling irresistibly soft and comfortable. Enjoy the delightful scent that lingers on your clothes, creating a pleasant and cozy experience all day long. Softlan Fabric Softener is a trusted choice for families, bringing a touch of luxury to everyday laundry. Say goodbye to roughness and static and embrace the incredible softness and delightful fragrance with Softlan Fabric Softener.', 335, 55, 'Softlan-Blue-img-1.jpg', '50.jfif', '49.jfif', 'Softlan', 'Fabric', 5, 'avaiable'),
(37, 'Woolite', 'Woolite Delicates is a gentle laundry detergent specially designed for delicate fabrics. Its mild formula helps preserve the softness and color of your delicate garments, such as lingerie, silk, and lace. Woolite Delicates cleans effectively without causing shrinking, stretching, or fading. Trust Woolite Delicates to care for your precious clothes, leaving them feeling soft and looking vibrant. Keep your delicate items looking new for longer with the trusted protection of Woolite Delicates.', 600, 60, '6.jpeg', '51.jfif', '52.jfif', 'Woolite', 'Detergent', 2, 'Not'),
(38, 'Express', '\"Express Powder: The ultimate laundry companion! Our powerful formula tackles tough stains and dirt, delivering outstanding cleaning results in no time. With its quick-dissolving technology, it ensures a speedy and efficient wash, leaving clothes fresh and vibrant. Suitable for all washing machines and fabrics, Express Powder is your go-to solution for busy lifestyles. Say goodbye to stubborn stains and hello to hassle-free laundry days. Experience the convenience and effectiveness of Express Powder today!\"', 340, 381, '9.jpg', '56.jfif', '55.jfif', 'Express', 'Detergent', 1, 'avaiable'),
(39, 'Snuggle', 'Find your serenity with White Lavender & Vanilla Orchid scent, an immersion of fresh lavender and white floral notes blended together with cozy vanilla, warm woods, and musk. Using fabric softener in the wash can provide better softness, better freshness, reducing wrinkles, and reducing static cling to the fabrics in your clothes, towels, and sheets. For a top loader washing machine, add Snuggle brand liquid fabric softener during the final rinse cycle or use an automatic dispenser for added convenience. To avoid spotting, do not pour Snuggle directly onto clothes. For a front loader machine, add Snuggle brand liquid fabric softener to the built-in fabric softener tray that is often placed to the right or left of the detergent tray. Safe for standard and HE washing machines.', 400, 284, '11.jpg', '58.jfif', '57.jfif', 'Snuggle', 'Fabric', 3, 'avaiable'),
(40, 'Robin', 'For impeccable clean and irresistibly fresh laundry results, use the Robin fabric stain remover liquid bleach. This Robin liquid bleach keeps the color of the fabric bright, even after repeated washing and brings life to the old fabrics. It keeps your clothes fragrant and fresh for a long time. Because of the extra bleach formula, it brings extra whiteness to your clothes. Robin Bleach makes your clothes soft, smooth & great to wear. Use and experience the long-lasting freshness, you get with the new like shine of clothes.', 500, 12, '9.jpeg', '60.jfif', '61.jfif', 'Robin', 'Bleach', 500, 'avaiable'),
(41, 'Carbona Laundry Stain Scrubber', 'Carbona Laundry Stain Scrubber: A revolutionary stain-fighting solution for your laundry woes. This powerful formula targets and eliminates stubborn stains with ease. Its unique scrub cap ensures deep penetration into fabrics, breaking down and lifting away even the toughest blemishes. Enjoy pristine, spotless clothes with Carbona Laundry Stain Scrubber', 577, 300, '12.jpg', '62.jfif', '63.jfif', 'Carbona', 'Laundry Stain ', 300, 'avaiable'),
(42, 'Clear Bleach-Free Laundry Stain Remove', 'Clear Bleach-Free Laundry Stain Remover and Color Protector: Experience the power of stain removal without harsh bleach. This advanced formula tackles stains while safeguarding colors. Gentle yet effective, it penetrates deep to lift and dissolve stains, leaving clothes spotless and vibrant. Preserve your garments with confidence using our bleach-free stain remover and color protector.', 1000, 122, 'Clorox-2-for-Colors-Bleach-Free-Laundry-Stain-Remover-and-Color-Booster-Clean-Linen-66-fl-oz_1f87d765-e64f-4a03-969a-a86e91b362ab.399cac2a6edc12018c6a42fc51e38c7d.webp', '231.jfif', '232.jfif', 'Clear', 'Bleach', 300, 'avaiable'),
(43, 'Lenor In-Wash:', ' Elevate your laundry experience with Lenor In-Wash scent booster. Infuse your fabrics with long-lasting freshness and delightful fragrance. The unique technology ensures a captivating scent that lingers throughout the day. Simply add to your wash cycle for a luxurious touch that leaves clothes feeling soft, smelling divine, and invitingly cozy.', 2350, 200, '14.jpg', '233.jpeg', '234.jpeg', 'Lenor', 'Stain remover', 194, 'avaiable'),
(44, 'HangOn Clothes Drying Rack', ' A practical and space-saving solution for drying your clothes indoors. This sturdy and versatile drying rack offers ample space for air-drying garments, reducing energy costs and extending the life of your clothes. With its foldable design.', 3000, 12, '15.jpeg', '235.jpeg', '236.jpeg', 'Hang', 'Drying Rack', 55, 'avaiable'),
(45, 'Lint Rollers', 'Lint Rollers: The ultimate tool for effortlessly removing lint, pet hair, and fuzz from clothing and furniture. Its adhesive surface traps unwanted particles, leaving fabrics and surfaces looking clean and pristine. Compact and portable, lint rollers are a must-have accessory to keep your wardrobe and home looking fresh and tidy.', 100, 22, '17.jpeg', '238.jpeg', '237.jpeg', 'Lint', 'Lint Rollers', 40, 'avaiable'),
(46, 'Tide Free & Gentle Detergent', ' Experience the power of Tide in a gentle, dye-free, and fragrance-free formula. This hypoallergenic laundry detergent is perfect for those with sensitive skin. It effectively lifts and removes stains, leaving clothes brilliantly clean and soft. Enjoy the trusted cleaning performance of Tide without the worry of dyes or fragrances.', 4000, 60, '18.jpg', '240.jpeg', '239.jpeg', 'Tide', 'Detergent', 50, 'avaiable'),
(47, 'Brite', 'Brite Machine Wash Powder now comes to the new and powerful machine specialist formula designed for especially your washing machine. with its double power stain magnets, brite removes tough stains effectively and maintains the quality of your clothes.', 1000, 60, '21.jpeg', 'image_2023-08-23_140749736.png', '241.jpeg', 'Bright', 'Detergent', 1, 'avaiable'),
(49, 'Vanish Stain Remover', 'vanish Powder Stain Remover Oxi Action effectively works to remove the toughest of stains from fabric. Its unique formula is designed to work fast and offers an unbeatable clean, removing 100% of tough stains, such as wine, blood, and grass, in one wash. With its easy to use powder formula, it is no wonder Vanish is the number one choice for stain removal.', 1500, 44, '23.jpeg', '246.jpeg', '247.jpeg', 'Vanish', 'Stain remover', 60, 'avaiable'),
(50, 'Laundry Pods (Lavender) Bag', ' Infused with natural essential oils and plant-based extracts, the Washing Pods protects the clothes fabric without shrinking, color fading, or stretching the clothes Natural Fragrance: Comes with natural fragrances either rose or lavender that are long-lasting and remain in your clothes for up to 6 weeks', 3000, 30, '24.jpg', '248.jpeg', '249.jpeg', 'Laundry', 'Laundry Pods ', 40, 'avaiable'),
(51, 'Downy Fresh', 'Downy Fresh Protect April Fresh In-Wash Odor Shield keeps you smelling great all over. Motion-activated fresheners neutralize bad odors with with a fresh scent as as you move through your day', 1000, 70, '26.jpg', '250.jpeg', '251.jpeg', 'Downy', 'Fabric softener', 4, 'avaiable'),
(52, 'Spray watch', 'The ultimate stain-fighting spray for your laundry challenges. This powerful pre-treatment formula targets tough stains and spots, penetrating deep into fabrics to dissolve and lift away even the most stubborn blemishes. Simply spray, let it sit, and then wash as usual for impeccably clean and fresh-smelling clothes. Say goodbye to stains with Spray n Wash.', 1200, 55, '26.jpeg', '453.jpeg', '454.jpeg', 'Spray', 'Stain remover', 4, 'avaiable'),
(53, 'Charlies soap', 'Charlies Soap Oxygen Bleach Charlies Soap Oxygen Bleach naturally releases safe peroxide and oxygen to tackle tough stains, whiten whites and eliminate odors.', 4000, 14, '27.jpeg', '254.jpeg', '455.jpeg', 'Charlies', 'Bleach', 3, 'avaiable'),
(54, 'Darks With Color Renew', 'Delicates laundry detergent is a gentle washing liquid, specially formulated to take care of your delicate garments in the wash.It can be used for machine washing in the gentle cycle, or for hand washing delicate fabrics such as silk and wool.', 4000, 66, '28.jpeg', '456.jpeg', '457.jpeg', 'Darks', 'Detergent', 5, 'avaiable'),
(55, 'Detergent Packs', 'Contains (2) 42-pack pouches of method laundry detergent packs. Laundry detergent packs with plant-based stain lifting power. Laundry detergent packs work in hot or cold water. Hypoallergenic formula brightens colors + whites.', 4000, 14, '29.jpg', '459jpeg.jpg', '458.jpeg', 'Detergent packs ', 'Detergent packs ', 5, 'avaiable'),
(56, 'Mollys Suds Dryer Balls. ', 'Experience the benefits of eco-friendly laundry with Mollys Suds Dryer Balls. These natural wool dryer balls are a sustainable alternative to traditional dryer sheets. They help reduce drying time, soften fabrics, and minimize wrinkles. With their gentle tumbling action, they also aid in reducing static cling. Add Mollys Suds Dryer Balls to your dryer for eco-conscious and effective laundry care.', 600, 14, '31.jpg', '461.jpeg.jfif', '460.jpeg', 'Molly', 'Dryer', 500, 'avaiable'),
(57, 'Beco', ' Beco Liquid Detergents are designed to work in every circumstance. The sheets can be used for washing in both cold and hot water temperatures. It could also be used for Top and Front Load Washing Machine, Bucket Hand Wash.', 5000, 66, '35.jpg', '462.jpeg', '463.jpeg', 'Beco', 'Fabric', 33, 'avaiable'),
(58, 'Rin', 'Rin Washing Powder is known for its powerful cleaning action, effective stain removal, and pleasant fragrance. It is designed to tackle tough stains and dirt, providing a thorough and fresh laundry experience. The detergent is suitable for both machine and hand washing, and it comes in various pack sizes to suit different laundry needs.', 3000, 60, '19.png', 'rinWashingPowder.jpg', 'rinWashingPowder1.jpg', 'Rin', 'Detergent', 30, 'avaiable'),
(62, 'Grain', 'Stain detergent is a specialized cleaning solution designed to remove tough stains from fabrics and surfaces. It contains active enzymes and surfactants that break down and lift stains such as grease, oil, food, and dirt. Effective for laundry and various cleaning tasks, stain detergents enhance the removal of stubborn blemishes.', 1000, 12, '36.jpeg', '38.jpg', '37.jpg', 'Gain', 'Detergent', 60, 'avaiable'),
(65, 'Tide', 'Tide detergent is a popular laundry cleaning product known for its powerful stain-removing capabilities. Formulated with advanced enzymes and surfactants, Tide effectively tackles various stains, such as dirt, grease, and food residues. Its innovative formula helps maintain fabric quality while providing a fresh, clean scent after each wash.', 500, 14, '39.jfif', '41.jfif', '40.jpg', 'tide', 'Detergent', 55, 'avaiable'),
(66, 'Persil', 'Persil is a well known laundry detergent brand recognized for its powerful cleaning capabilities. Offering a range of products including liquid and powder detergents  Persil is renowned for its stain fighting technology and effective cleaning even in cold water. Its a popular choice for those seeking superior laundry results', 1000, 66, '42.jpg', '43.jpg', '44.jpg', 'persil', 'Detergent', 77, 'avaiable'),
(67, 'Surf', 'Surf Excel washing powder is renowned for its effective stain-removing capabilities. With a powerful formula, it efficiently tackles tough stains while being gentle on fabrics. Trusted by many, Surf Excel ensures clean and bright laundry results, making it a popular choice for families seeking quality washing performance.', 1983, 44, '45.jfif', '46.jfif', '47.jfif', 'surf', 'Detergent', 60, 'avaiable'),
(68, 'Cheer', '\r\nCheer detergent offers vibrant cleaning results. Known for its color safe and HE-compatible formula, it maintains fabric integrity while removing stains effectively. Families trust Cheer for its ability to brighten clothes and deliver reliable laundry outcomes, making it a go to option for maintaining garment freshness and cleanliness.', 300, 55, '49.jfif', '50.jfif', 'image_2023-08-22_151447479.png', 'Cheer', 'Detergent', 50, 'avaiable'),
(69, 'Brite', 'Brite is a popular laundry detergent brand known for its effective stain removal and brightening properties. With various formulations available, it caters to different laundry needs while maintaining fabric quality. Trusted by many households, Brite ensures clean and fresh clothing, making it a preferred choice for laundry care.\r\n\r\n\r\n\r\n\r\n', 388, 88, '51.jfif', '52.jfif', 'image_2023-08-22_152837456.png', 'brite', 'Detergent', 77, 'Not available'),
(70, 'Bonus', 'Bonus is a recognized laundry detergent brand in Pakistan delivering effective cleaning results. Trusted for its stain fighting prowess and affordability  Bonus offers various formulations to suit different laundry needs. Its a popular choice among consumers looking for a reliable and budget friendly option to keep their clothes clean and fresh', 2992, 90, '53.jpg', '53.jpg', '52.jpg', 'bonus', 'Detergent', 55, 'avaiable'),
(71, 'Ariel', 'Ariel, a prominent laundry detergent brand, is known for its advanced cleaning technology. With a focus on stain removal, it ensures thorough results even in challenging conditions. Offering various variants like liquid and powder, Ariel maintains fabric quality while delivering exceptional cleanliness, making it a preferred choice for households worldwide', 800, 77, '464.jpeg', '56.jfif', '57.jfif', 'Areil', 'Detergent', 55, 'avaiable'),
(72, 'Rim', 'Rin, a well-regarded detergent brand, is recognized for its stain-fighting capabilities. With a range of products, including liquid and powder options, Rin effectively cleans clothes while retaining fabric integrity. Renowned for its quality and affordability, Rin appeals to those seeking dependable laundry solutions to tackle stains and maintain garment freshnes', 590, 99, '58.jfif', '59.jfif', '60.jfif', 'rim', 'Detergent', 66, 'avaiable'),
(73, 'Express Power', 'Express Power is a notable laundry detergent brand, valued for its efficient cleaning performance. With a focus on powerful stain removal, it offers a range of options to cater to diverse laundry needs. Trusted for its effectiveness and affordability, Express Power is a go-to choice for maintaining clean and fresh clothes.', 600, 33, '61.jfif', '61.jfif', '62.jpg', 'express', 'Detergent', 77, 'Not available'),
(74, 'Downy', 'Downy is a renowned fabric softener brand offering enhanced laundry experiences. Known for its softening and fragrance-boosting qualities, Downy infuses clothes with a gentle freshness. With various scents and formulations, it helps reduce static, ease ironing, and prolong fabric life, making it a trusted choice for achieving cozy, great-smelling garments', 500, 88, '68.jfif', '64.jfif', '64.jfif', 'Downy', 'Fabric', 77, 'avaiable'),
(76, 'Gain Liquid Fabric Softener', 'This is not your everyday fabric softener. This is pure liquid ahhhhmazing. With the irresistible combination of awe-inspiring scent and oh-so-indulgent softness found in Gain Original Fabric Softener, your laundry will feel as good as it smells. Let the self-hugging begin. And because of our incredible Aromaboost technology, you can indulge your senses for weeks of long lasting freshness. With Gain Original Fabric Softener you’re in for an experience that is so soft and so scenty, you’re sure to fall in love. For the same amazing scent, try Gain Original Flings Laundry Detergent, In-Wash Scent Booster Beads and Dryer Sheets too.', 1200, 30, '64.jfif', '65.jpg', '66.jfif', 'Grain', 'Fabric softener', 50, 'avaiable'),
(77, 'Fluffy', '\"Fluffy\" fabric softener offers a delightful touch of softness and freshness to your laundry. Its gentle formula helps reduce wrinkles, static cling, and enhances the overall comfort of your clothes. With a range of enchanting scents, \"Fluffy\" leaves fabrics feeling luxuriously soft and inviting, elevating your laundry experience.', 3000, 90, '79.jfif', '70.jpg', '71.jpg', 'Fluffy', 'Fabric softener', 66, 'avaiable'),
(78, 'Cuddly Concentrate', '\r\nCuddly Concentrate fabric softener brings an enchanting essence to your laundry. With its potent formula, it transforms fabrics, making them exceptionally soft while reducing wrinkles and static. Infused with captivating fragrances, Cuddly Concentrate adds a lasting touch of freshness, enhancing the comfort and allure of your garments.', 381, 40, '72.jpg', '73.jpg', '74.jpg', 'Cuddly ', 'Fabric softener', 55, 'avaiable'),
(79, 'Purity Sensitive ', 'Purity Sensitive Fabric Softener is thoughtfully crafted for delicate fabrics and sensitive skin. Its hypoallergenic formula adds a gentle touch of softness, reducing irritation and enhancing comfort. Free from harsh chemicals and fragrances, Purity cares for your clothes and loved ones, leaving fabrics feeling cozy and soothingly pure.', 678, 80, '75.jfif', '76.jfif', '77.jfif', 'Purity ', 'Fabric softener', 77, 'avaiable'),
(80, 'Soften', 'Soften Ocean Fresh Fabric Conditioner transports your senses to serene coastal shores. Its advanced formula nurtures fabrics, diminishing wrinkles and static. Infused with a refreshing oceanic fragrance, it revitalizes clothes while adding a luscious softness. Elevate your laundry routine with the invigorating experience of Softens Ocean Fresh embrace.\r\n', 600, 44, '78.jfif', 'SoftenOceanFreshFabricConditioner1.jpg', 'SoftenOceanFreshFabricConditioner.jpg', 'Soften', 'Fabric', 50, 'avaiable'),
(81, 'EcoZone Fabric ', 'Ecozone s tallow-free Fabric Conditioners contain natural plant extracts to help keep your laundry & fabrics lovingly soft for 37 washes. The pure ingredients keep fibres smoother so clothes feel gentle and forgiving against your skin.\r\nInnocence has a sensational floral fragrance with fresh top notes on a floral heart of rose, lily of the valley and violets.\r\n', 475, 90, '81.jfif', '82.jfif', '83.jpg', 'EcoZone Fabric', 'Fabric softener', 77, 'avaiable'),
(82, 'Comfort Lily Fresh ', 'OMFORT FABRIC CONDITIONER: Detergents can often tangle fibres in your clothes, making them appear rough, dull, and lifeless. Our After Wash Liquid Comfort Fabric Conditioner adds shine and softness back into your clothes, even after repeated washing.', 600, 66, '84.jpg', '86.jpg', '85.jpg', 'Comfort ', 'Fabric softener', 12, 'avaiable'),
(83, 'Anco ', 'Anco Fabric Softener enriches your laundry with a touch of luxury. Its innovative formula combats wrinkles and static, delivering exceptionally soft and smooth fabrics. Infused with a delicate fragrance, Anco enhances the sensorial experience, making each garment a source of comfort and elegance, perfect for your daily moments.', 600, 12, '83.jfif', '84.jfif', '85.jfif', 'anco ', 'Fabric softener', 66, 'avaiable'),
(84, 'Shout', 'Shout Advanced Stain Remover is a powerful solution for tackling tough stains. Its advanced formula penetrates deep into fabrics, breaking down and lifting away stains like grease, oil, and ink. Versatile and effective, it revitalizes clothes, making them look fresh and clean, while maintaining the fabric integrity and color vibrancy.', 800, 14, '89.jfif', '88.jpg', '89.jpg', 'Shout', 'Stain remover', 60, 'avaiable'),
(85, 'Tide To Go', 'Tide To Go is an instant stain remover pen that provides on the spot stain treatment. Compact and convenient, its designed for quick application to prevent stains from setting in until you can launder the item properly. Its powerful formula helps lift a variety of stains, making it a handy tool for on-the-go stain emergencies.', 576, 55, '86.jfif', '87.png', '88.jfif', 'Tide To Go', 'Stain remover', 12, 'avaiable'),
(86, 'Clorox 2', 'Clorox 2 is a versatile stain remover and color booster. Its dual-action formula targets tough stains, helping to break them down while keeping colors vibrant. Suitable for both whites and colored fabrics, Clorox 2 enhances your laundry routine by maintaining the integrity of your clothes while effectively tackling stains for a cleaner, brighter result.', 878, 99, '90.jfif', '91.jfif', '92.jfif', 'Clorox 2', 'Stain remover', 50, 'avaiable'),
(87, 'zout', 'Zout Stain Remover is a specialized solution for a range of stains. Its enzyme-based formula targets protein, oil, and other tough stains, breaking them down effectively. Designed for pre-treatment or as an additive in laundry, Zout revitalizes fabrics while ensuring stain removal, making your clothes look fresh and spotless with ease.', 2000, 77, '90.jpg', '94.jfif', '95.jfif', 'zout', 'Stain', 12, 'avaiable'),
(88, 'Grandma s Secret Spot Remover', 'Grandmas Secret Spot Remover is a trusted stain solution. With a concentrated formula, it swiftly tackles various stains, from oil and grease to ink and wine. Versatile and easy to use, its an essential tool for maintaining your fabrics pristine appearance, leaving them clean and looking as if the stains were never there.', 1000, 77, '96.jfif', '98.jfif', '97.jfif', 'Grandmas Secret ', 'Stain remover', 4, 'avaiable'),
(89, 'Carbona', 'Carbona Stain Devils is a collection of stain-specific solutions. Tailored to combat a variety of stains like ink, coffee, blood, and more, each formula is carefully crafted to remove specific stains without damaging fabrics. With easy application and proven effectiveness, Carbona Stain Devils offer a reliable solution for maintaining spotless clothing and fabrics.', 300, 30, '99.jfif', '101.jfif', '100.jfif', 'Carbona', 'Stain', 55, 'avaiable'),
(90, 'Dr. Beckmann Stain Devils', 'Dr. Beckmann Stain Devils are targeted stain removers for diverse stain types. Specially formulated, each variant addresses specific stains like red wine, grease, ink, and more. These powerful solutions provide effective pre-treatment for stains, ensuring fabrics remain pristine. Dr. Beckmann Stain Devils are a reliable choice for maintaining stain-free clothing.', 800, 77, '101.png', '103.jfif', '102.jfif', 'Dr. Beckmann ', 'Stain remover', 90, 'avaiable'),
(91, 'OxiClean Stain Remover', 'OxiClean Stain Remover is a trusted laundry ally. Its powerful oxygen-based formula targets and lifts stubborn stains, brightening colors and whites without damaging fabrics. Suitable for various surfaces, OxiClean tackles tough stains with ease, revitalizing your clothes and home. Experience the magic of OxiClean for stain-free confidence.', 2981, 50, '104.jfif', '105.jfif', '107.jfif', 'OxiClean ', 'Stain remover', 55, 'avaiable'),
(92, 'Spray', 'Spray n Wash is a reliable stain-fighting solution for your laundry woes. With its advanced formula, it penetrates deep into fabrics, breaking down and lifting tough stains like grease, dirt, and food. Simply apply before washing to enhance the effectiveness of your detergent, ensuring cleaner, fresher clothes. Say goodbye to stubborn stains with Spray n Wash.', 400, 14, '108.jfif', '110.jfif', '109.jfif', 'Spray', 'Stain remover', 10, 'avaiable'),
(93, 'Lysol', 'Lysol Bleach powers through tough stains, disinfecting surfaces and fabrics. Its advanced formula combines the cleaning power of bleach with Lysols trusted germ-killing efficacy. Ideal for whites and deeply soiled laundry, Lysol Bleach ensures a thorough clean while helping to eliminate harmful germs, leaving your home refreshed and sanitized.', 2950, 30, '111.jfif', '112.jfif', '113.jfif', 'Lysol', 'Bleach', 77, 'avaiable'),
(95, 'Ajax bleach', ' Ajax bleach is known for its cleaning and whitening properties. Its commonly used to remove tough stains and disinfect surfaces. For specific images of Ajax bleach products, you can search on online retailers, search engines, or visit the official Ajax website.', 1000, 30, '117.jfif', '118.jfif', '119.jfif', 'Ajax', 'Bleach', 55, 'avaiable'),
(98, 'Great', 'Great Value Bleach, a Walmart brand, offers reliable cleaning and whitening. Its potent formula tackles stains and brightens whites, making it an essential laundry and household solution. Whether disinfecting surfaces or revitalizing fabrics, Great Value Bleach delivers effective results, providing value and cleanliness for your everyday needs.', 600, 50, '124.jfif', '111.jfif', '125.jfif', 'Great', 'Bleach', 40, 'avaiable'),
(99, 'Bleach  Kao Bleach ', 'Kao Bleach is a household cleaning product renowned for its effective stain and germ removal properties. It contains sodium hypochlorite, which acts as a powerful disinfectant and whitening agent. When used carefully, it can sanitize surfaces and brighten fabrics. Remember to follow safety instructions and avoid mixing with other chemicals.', 400, 14, '126.jfif', '127.jfif', '128.jfif', 'Bleach  Kao Bleach ', 'Bleach', 12, 'Not available'),
(100, 'Downy ', 'Downy is a popular brand of fabric conditioner known for its softening and freshening effects on laundry. It comes in various scents and formulations to cater to different preferences and needs. Downy fabric conditioner helps reduce static cling, make clothes feel smoother, and leave a pleasant fragrance. It can be used with both machine-washed and hand-washed laundry to enhance the overall laundry experience.', 560, 50, '127.jpg', '130.jfif', '129.jfif', 'downy ', 'Fabric conditioner', 60, 'Not available'),
(101, 'Snuggle', 'Snuggle is another well known brand of fabric conditioner that offers a range of products designed to soften and freshen laundry. Snuggle fabric conditioners come in various scents, formulations, and formats, including liquid and dryer sheets. Similar to other fabric conditioners, Snuggle helps reduce static, adds a soft touch to fabrics, and leaves a delightful aroma. Its commonly used in both machine washed and hand-washed laundry to provide a cozy and inviting feel to clothes and linens.', 684, 69, '131.jfif', '132.jfif', '133.jfif', 'Snuggle', 'Fabric conditioner', 50, 'avaiable'),
(102, 'Lenor', 'Fabric conditioners, like Lenor, are products designed to be used in the laundry process along with detergent. They are used to improve the feel, appearance, and scent of clothes after washing. Here are some key points about Lenor fabric conditioner:', 680, 54, '134.jfif', '136.jfif', '135.jfif', 'Lenor', 'Fabric conditioner', 55, 'avaiable'),
(103, 'Suavitel ', 'Suavitel fabric conditioner enhances laundry with a touch of softness and a lasting, refreshing fragrance. It reduces static cling, simplifies ironing, and leaves clothes feeling comfortable and cozy. An ideal choice for a delightful laundry experience.', 609, 43, '138.jfif', '140.jfif', '139.jfif', 'Suavitel ', 'Fabric conditioner', 12, 'avaiable'),
(104, 'Ecover ', 'Ecover fabric conditioner is a sustainable choice for softening laundry. Its formulated with plant-based ingredients, leaving clothes feeling naturally comfortable. With Ecover, you can enjoy soft, fresh-smelling garments while minimizing environmental impact.', 683, 59, '141.jfif', '142.jfif', '143.jfif', 'Ecover ', 'Fabric conditioner', 40, 'avaiable'),
(105, 'Purex ', 'Purex fabric conditioner offers a wonderful laundry experience. It softens clothes, reduces static cling, and adds a pleasant fragrance. With Purex, your garments become noticeably smoother and more comfortable, making every wear a delight.', 1200, 20, '144.jfif', '146.jfif', '145.jfif', 'purex ', 'Fabric conditioner', 77, 'avaiable'),
(106, 'Silan ', 'Silan fabric conditioner brings a touch of luxury to your laundry. Infused with captivating scents, it softens clothes, reduces wrinkles, and minimizes static cling. Silan elevates your garments, giving them a lasting freshness and an irresistible softness.', 980, 90, '147.jfif', '148.jfif', '149.jfif', 'silan ', 'Fabric conditioner', 50, 'avaiable'),
(107, 'Vernel ', 'Vernel fabric conditioner transforms your laundry routine. With its unique formulas, it adds an extra layer of softness to your clothes, reduces wrinkles, and leaves a delightful, long-lasting fragrance. Elevate your fabrics with Vernel for a truly indulgent experience.', 4000, 60, '150.jfif', '152.jfif', '151.jfif', 'Vernel ', 'Fabric conditioner', 30, 'avaiable'),
(108, 'Astonish', 'Astonish fabric conditioner redefines your laundry routine. With its innovative formula, it softens clothes, reduces static cling, and imparts a fresh, invigorating scent. Elevate your garments with Astonish for a comforting, delightful touch after every wash.', 430, 20, '153.jfif', '155.jfif', '154.jfif', 'astonish ', 'Fabric conditioner', 65, 'avaiable'),
(109, 'Cuddly', '\r\nCuddly is a brand of fabric conditioner that is known for its softening and scent-enhancing properties. It is often used in the laundry process along with detergent to provide a smoother texture and a pleasant fragrance to clothes. Cuddly fabric conditioner is designed to make clothes feel comfortable against the skin and reduce static cling.', 680, 90, '156.jfif', '157.jfif', '158.jfif', 'cuddly ', 'Fabric conditioner', 50, 'avaiable'),
(110, 'downy wrinkle releaser', 'Downy Wrinkle Releaser is a fabric care product produced by Procter & Gamble (P&G). Its designed to help reduce wrinkles in clothing and fabric without the need for ironing. The product comes in a spray bottle and is meant to be sprayed onto garments to relax wrinkles and leave them looking smoother and fresher', 2000, 63, '159.jfif', '160.jfif', '161.jfif', 'downy wrinkle releaser', 'Wrinkle Release Spray', 55, 'avaiable'),
(111, 'Faultless', 'Faultless is a brand that offers a range of laundry-related products, including wrinkle release sprays and other fabric care solutions. Faultless products are designed to help consumers maintain their clothing and fabrics in a more convenient and efficient manner. The brand is known for its expertise in fabric care and wrinkle management', 3000, 89, '162.jfif', '164.jfif', '163.jfif', 'Faultless', 'Wrinkle Release Spray', 67, 'avaiable'),
(112, 'Wrinkle Releaser', 'Wrinkle releasers\" are products designed to help remove wrinkles from clothing and fabrics without the need for ironing. They typically come in spray form and work by relaxing the fibers in the fabric, making it easier to smooth out wrinkles', 3500, 20, '165.jfif', '128.jpg', '129.jpg', 'Wrinkle Releaser', 'Wrinkle Release Spray', 30, 'avaiable'),
(113, 'Magic Wrinkle Remove', 'Magic Wrinkle Remover is a convenient solution for quickly eliminating wrinkles from clothing and fabrics. Its spray-on formula relaxes fabric fibers, making it easy to smooth out wrinkles without ironing. Just spray, tug, and watch the wrinkles disappear, leaving your clothes looking fresh and well-pressed in no time.', 3977, 20, '167.jfif', '169.jfif', '168.jfif', 'Magic Wrinkle', 'Wrinkle Release Spray', 30, 'avaiable'),
(114, 'shout color ', 'Shout Color Catcher sheets are innovative laundry aids that aim to save you time and worry when doing your laundry. When you wash clothes of different colors together, theres a risk that some dyes might bleed and transfer onto other garments, potentially causing color fading or staining. Shout Color Catcher sheets are designed to absorb and trap these loose dyes, preventing them from attaching to other fabrics in the load', 2983, 90, '170.jfif', '171.jfif', '172.jfif', 'Shout Color', ' Color catcher', 9, 'avaiable'),
(115, 'Carbona Color Grabber', 'Carbona Color Grabber sheets are a convenient and effective solution for preventing color transfer and bleeding during laundry. When you mix different colored garments in a wash, theres a risk that dyes from one fabric might bleed and stain other items. Carbona Color Grabber sheets are designed to absorb and trap these loose dyes, preventing them from attaching to other fabrics in the load', 500, 88, '173.jfif', '174.jfif', '175.jfif', 'Carbona Color Grabber:', ' Color catcher', 30, 'avaiable'),
(116, 'Dylon', 'Dylon Colour Catcher sheets are laundry essentials that help prevent color bleeding. By absorbing stray dyes released during washing, they protect clothes from color transfer accidents. Convenient and easy to use, they allow mixing colors without sorting, preserving garment vibrancy and offering peace of mind.', 2000, 58, '176.png', '178.jfif', '177.jfif', 'Dylon', 'Color  catcher', 77, 'avaiable'),
(117, 'Woolite', 'Woolite Color Catcher sheets prevent color mixing in laundry. They absorb stray dyes, safeguarding clothes from color transfer. Simplify washing, keep colors vibrant, and wash with confidence using these convenient sheets.', 2000, 25, '179.jfif', '180.jfif', '181.jfif', 'Woolite', 'Color  catcher', 60, 'avaiable'),
(118, 'Rit Dye ', 'Rit Dye Color Catcher sheets are essential laundry companions that prevent color bleeding. Designed to absorb loose dyes during washing, they ensure that vibrant colors stay intact. Simplify your laundry routine by mixing colors without worry, and enjoy the confidence of keeping your garments looking their best.', 2500, 77, '182.jfif', '183.jfif', '184.jfif', 'Rit Dye ', 'Color  catcher', 77, 'avaiable'),
(119, ' Dirt Collector Sheets', '\r\nPerwoll ReNew Color Catche dec is a laundry product designed to protect your clothes colors. It helps prevent color bleeding and fading during washes. By trapping loose dyes, it ensures vibrant and fresh-looking garments. Using innovative technology, it maintains the quality of your clothes, allowing you to wash mixed color loads with confidence.', 2000, 37, '185.jfif', '186.jfif', '187.jfif', 'Dirt Collector Sheets', 'Color  catcher', 66, 'avaiable'),
(120, 'Perwoll ReNew ', 'Perwoll ReNew Color Catcher is an advanced laundry solution. It prevents color transfer and bleeding during washing, preserving the vibrancy of clothes. By absorbing loose dyes, it safeguards fabrics from discoloration, allowing mixed color loads. This innovation ensures lasting brilliance and convenience, enhancing your laundry routine', 4000, 79, '189.jfif', '191.jfif', '190.jfif', 'Perwoll ReNew ', 'Color  catcher', 38, 'avaiable'),
(121, 'Carbona', 'Carbona Color Grabber helps maintain your clothes brilliance. This laundry essential prevents color bleeding, capturing loose dyes and dirt in every wash. Compatible with various fabrics, it safeguards garments from discoloration, allowing confident mixing of colors. Make laundry worry-free by including Carbona Color Grabber to extend the life of your favorite clothes.', 1900, 20, '199.jfif', '193.jfif', '192.jfif', 'Carbona', 'Color  catcher', 55, 'avaiable'),
(122, 'Febreze Fabric Refresher', 'Febreze Fabric Refresher is a trusted odor eliminator. Its unique formula neutralizes unwanted smells on fabrics, leaving them smelling fresh and clean. Ideal for upholstery, bedding, and clothing, it offers a quick and effective way to refresh your surroundings. Just spray and let the pleasant scent transform your home, making it more inviting and comfortable.', 3500, 46, '194.jfif', '196.jfif', '195.jfif', 'Febreze ', 'Odor eliminator', 99, 'avaiable'),
(123, 'renuzit odor neutralizer', '\"Renuzit Odor Neutralizer\" is a product designed to eliminate and neutralize odors in various spaces. It typically comes in the form of a gel or spray that can be used to refresh fabrics, rooms, and other areas where unwanted odors are present.', 1500, 54, '195.jpg', '198.jfif', '197.jfif', 'renuzit odor neutralizer', 'Odor eliminator', 97, 'avaiable'),
(124, 'Downy ', 'Downy laundry scents offer a delightful experience. With various options like \"April Fresh\" or \"Clean Breeze,\" they infuse your fabrics with a long-lasting, refreshing fragrance. Transform laundry into a sensory pleasure as these scents linger on clothes, providing a sense of cleanliness and comfort throughout the day.', 3013, 55, '200.jfif', '202.jfif', '200.jfif', 'Downy ', ' laundry scents ', 59, 'avaiable');
INSERT INTO `laundaryproducts` (`id`, `Title`, `Descripition`, `Price`, `Quantity`, `img`, `img2`, `img3`, `brand`, `category`, `weight`, `is_available`) VALUES
(125, 'Downy In-Wash', 'Downy In-Wash Scent Booster Beads elevate your laundry routine. These innovative beads infuse your clothes with captivating fragrances, such as \"April Fresh\" or \"Lavender Serenity,\" during the wash cycle. They dissolve completely, leaving behind a lasting burst of freshness. Simply add them to your load for a personalized touch that makes your fabrics smell extraordinary, even after drying.', 1000, 90, '204.jfif', '205.jfif', '203.jpg', 'Downy', ' laundry scents', 50, 'avaiable'),
(126, 'Fluffy', '\"Fluffy\" refers to a soft, airy, and light texture that gives a feeling of comfort and coziness. In the context of laundry and fabrics, \"fluffy\" often describes clothes and linens that have been properly washed, dried, and possibly treated with fabric softeners or dryer sheets. Fluffy fabrics are inviting to touch, offer a sense of luxury, and provide warmth. Achieving a fluffy texture can enhance the overall comfort and aesthetic of your living spaces.', 1300, 33, '206.jfif', '06.jfif', '207.jfif', 'Fluffy', 'Laundary secnts', 66, 'avaiable'),
(127, 'Light Laundry ', 'ARM & HAMMER Light In-Wash Scent Booster in Lavender Escape delivers lasting light freshness with 4 essential ingredients and no harsh chemicals. This laundry scent booster is a blend of 4 essential ingredients—soothing light lavender fragrance, crystalized minerals, pure ARM & HAMMER Baking Soda, and a non-sticking agent', 360, 65, '208.jfif', '209.jfif', '210.jfif', 'Light Laundry ', 'Laundary secnts', 66, 'avaiable'),
(128, 'In-Wash Scent Booster', 'In-Wash Scent Booster is a laundry product designed to enhance your clothing with a burst of delightful fragrance. These booster beads or crystals are added directly to your washing machine during the wash cycle. As they dissolve, they release a long-lasting scent that infuses your clothes, linens, and fabrics. In-Wash Scent Boosters come in various scents, allowing you to customize your laundry experience and leave your garments smelling fresh and inviting.', 3500, 48, '211.jpg', '212.jpg', '211.jpg', 'In-Wash Scent Booster', 'Laundary secnts', 77, 'avaiable'),
(132, 'Whitmor', 'Whitmor Dryer Balls are a convenient and efficient laundry accessory. Made from durable and non-toxic materials, these dryer balls work to separate and lift fabrics in the dryer, promoting better airflow and reducing drying time. As a result, you save on energy and utility costs. The friction from the dryer balls helps soften clothes and minimize wrinkles, while also reducing static cling. By eliminating the need for disposable dryer sheets, Whitmor Dryer Balls are an eco-friendly choice that contributes to a more sustainable laundry routine. ', 318, 37, 'WhitmorDryerBalls.jpg', 'WhitmorDryerBalls2.jpg', 'WhitmorDryerBalls1.jpg', 'Whitmor', 'Dryer', 60, 'avaiable');

-- --------------------------------------------------------

--
-- Table structure for table `laundary services`
--

CREATE TABLE `laundary services` (
  `id` int(11) NOT NULL,
  `serviceTitle` varchar(250) NOT NULL,
  `serviceDescription` varchar(2500) NOT NULL,
  `serviceImageURL` varchar(1000) NOT NULL,
  `servicePrice` varchar(1000) NOT NULL,
  `duration` varchar(1000) NOT NULL,
  `is_active` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `laundary services`
--

INSERT INTO `laundary services` (`id`, `serviceTitle`, `serviceDescription`, `serviceImageURL`, `servicePrice`, `duration`, `is_active`) VALUES
(9, 'Effortless Wash and Fold Service', 'Our Effortless Wash and Fold Service takes the hassle out of laundry day. Simply drop off your dirty clothes, and our expert team will handle the rest. We carefully sort, wash, dry, fold, and package your laundry with precision and care. Enjoy the convenience of clean, neatly folded clothes without lifting a finger.', 'washandfold.jpg', '250', '48 hours', 'active'),
(10, 'Premium Dry Cleaning Service', 'Experience the pinnacle of garment care with our Premium Dry Cleaning Service. Our skilled professionals utilize advanced techniques and eco-friendly solvents to gently clean and rejuvenate your delicate fabrics. From suits and dresses to intricate garments, we ensure exceptional results and meticulous attention to detail. Trust us to restore your clothing to its original elegance.', 'drycleaning.jpg', '1000', '48-72 hours', 'active'),
(11, 'Crisp and Wrinkle-Free Ironing Service', 'Achieve perfectly pressed and wrinkle-free garments with our professional Ironing Service. Our skilled team meticulously irons your clothes, ensuring they look impeccable and ready to wear. From shirts and blouses to pants and dresses, we pay attention to every detail to deliver a polished and professional finish.', 'ironing.jpg', '300', '24-48 hours', 'active'),
(12, 'Effective Stain Removal Service', 'Say goodbye to stubborn stains with our Effective Stain Removal Service. Our expert team utilizes specialized techniques and advanced stain removal products to tackle even the toughest stains. Whether its coffee, wine, ink, or grease, we are dedicated to restoring your garments to their original pristine condition. Trust us to revive your favorite clothes and eliminate unsightly blemishes.', 'StainRemoval.jpg', '500', '48 hours', 'active'),
(13, 'Expert Garment Repair Service', 'Dont let a damaged garment go to waste! Our Expert Garment Repair Service is here to breathe new life into your beloved clothes. From fixing torn seams and replacing buttons to mending zippers and hemming, our skilled team is well-equipped to handle various garment repairs. Trust us to restore your favorite pieces and extend their lifespan, so you can continue to enjoy wearing them.', 'GarmentRepair.jpg', '2000', '48-72 hours', 'active'),
(14, 'Refreshing Bedding and Linen Service', 'Experience the luxury of fresh and crisp bedding and linens with our Refreshing Bedding and Linen Service. We specialize in cleaning and revitalizing your sheets, duvet covers, pillowcases, and other linens to ensure a clean and comfortable sleep environment. Our meticulous process removes dirt, dust, and allergens, leaving your bedding feeling soft, hygienic, and inviting.', 'BeddingandLinen.jpg', '2500', '48-72 hours', 'active'),
(15, 'Professional Mat and Rug Cleaning Service', 'Restore the beauty and cleanliness of your mats and rugs with our Professional Mat and Rug Cleaning Service. Our dedicated team utilizes advanced cleaning techniques and specialized equipment to effectively remove dirt, stains, and odors from your mats and rugs. We handle a wide range of materials and sizes, ensuring thorough and gentle cleaning to enhance the longevity and appearance of your mats and rugs.', 'MatandRugCleaning.jpg', '5000', '5-7 days', 'active'),
(16, 'Professional Uniform Cleaning Service', 'Maintain a polished and professional appearance with our Professional Uniform Cleaning Service. We understand the importance of clean and well-presented uniforms in representing your business. Our dedicated team uses specialized cleaning techniques to remove stains, odors, and bacteria from uniforms, ensuring they look and feel fresh. Trust us to keep your uniforms in top condition, ready for your team to make a great impression.', 'UniformCleaningService.jpg', '1500', '24-48 hours', 'active'),
(17, 'Exquisite Wedding Dress Preservation Service', 'Preserve the beauty and memories of your special day with our Exquisite Wedding Dress Preservation Service. We understand the sentimental value of your wedding dress and offer meticulous care to ensure its longevity. Our expert team delicately cleans, treats, and packages your wedding gown using acid-free materials and specialized preservation techniques. Trust us to safeguard your cherished dress, allowing future generations to admire its timeless elegance.', 'WeddingDressPreservationservice.jpg', '6000', '5-7 days', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `monthly_plan`
--

CREATE TABLE `monthly_plan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `price` varchar(250) NOT NULL,
  `pick_up_localtion` varchar(250) NOT NULL,
  `pick_off_localtion` varchar(250) NOT NULL,
  `service_type` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `monthly_plan`
--

INSERT INTO `monthly_plan` (`id`, `user_id`, `price`, `pick_up_localtion`, `pick_off_localtion`, `service_type`, `status`) VALUES
(1, 9, '500', 'jnhbgv', 'jnhbg', 'Basic', ''),
(2, 9, '500', 'jnhbgv', 'jnhbg', 'Basic', ''),
(3, 9, '800', 'jnhbg', 'bgv', 'Standard', ''),
(4, 9, '1200', 'n hbg', 'hnbgv', 'Premium', ''),
(5, 9, '1200', 'n hbg', 'hnbgv', 'Premium', ''),
(6, 9, '1200', 'n hbg', 'hnbgv', 'Premium', ''),
(7, 9, '1200', 'n hbg', 'hnbgv', 'Premium', ''),
(8, 9, '1200', 'n hbg', 'hnbgv', 'Premium', ''),
(9, 43, '800', 'Aptech Metro Star Gate', 'Aptech Metro Star Gate', 'Standard', ''),
(10, 43, '800', 'Aptech Metro Star Gate', 'Aptech Metro Star Gate', 'Standard', ''),
(11, 44, '800', 'khi', 'khi', 'Standard', '');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `name`, `email`) VALUES
(1, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(2, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(3, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(4, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(5, 'Abdul Rehman', 'tomiwaotesile01@gmail.com'),
(6, 'Abdul Rehman', 'abdulrean282@gmail.com'),
(7, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(8, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(9, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(10, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(11, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(12, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(13, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(14, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(15, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(16, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(17, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(18, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(19, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(20, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(21, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(22, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(23, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(24, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(25, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(26, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(27, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(28, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(29, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(30, 'Abdul Rehman', 'rehmanabdul1445@gmail.com'),
(31, 'Umar Ibqal', 'umariqbal006@gmail.com'),
(32, 'Abdul Rehman', 'abdulrean282@gmail.com'),
(33, 'Abdul Rehman', 'abdulrean282@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `new_order`
--

CREATE TABLE `new_order` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL,
  `number` int(11) NOT NULL,
  `email` varchar(250) NOT NULL,
  `method` varchar(250) NOT NULL,
  `total_products` int(11) NOT NULL,
  `total_price` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `new_order`
--

INSERT INTO `new_order` (`order_id`, `user_id`, `name`, `number`, `email`, `method`, `total_products`, `total_price`, `status`) VALUES
(14, 9, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', 'cash on delivery', 3, '3,800.00', 'completed'),
(15, 9, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', 'cash on delivery', 2, '6,850.00', ''),
(16, 9, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 2, '800.00', ''),
(17, 9, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 2, '800.00', ''),
(18, 9, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 1, '350.00', ''),
(19, 43, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 2, '4,620.00', ''),
(20, 43, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 2, '4,620.00', ''),
(21, 43, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 1, '1,500.00', ''),
(22, 43, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 2, '9,366.00', ''),
(23, 43, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 4, '4,540.00', ''),
(24, 43, 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '', 4, '10,000.00', ''),
(25, 44, 'umar iqbal', 2147483647, 'umer@gmail.com', '', 2, '1,071.00', '');

-- --------------------------------------------------------

--
-- Table structure for table `ordered_products`
--

CREATE TABLE `ordered_products` (
  `id` int(11) NOT NULL,
  `Order_Id` varchar(250) NOT NULL,
  `product_id` int(11) NOT NULL,
  `title` varchar(1000) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ordered_products`
--

INSERT INTO `ordered_products` (`id`, `Order_Id`, `product_id`, `title`, `price`, `quantity`, `user_id`, `status`) VALUES
(30, '14', 16, 'FlexiDry Laundry Drying Rack', 3000, 1, 9, 'completed'),
(31, '14', 7, 'SparkleClean', 350, 1, 9, 'inprocess'),
(32, '14', 8, 'SilkTouch Fabric Softener', 450, 1, 9, 'completed'),
(33, '15', 7, 'SparkleClean', 350, 11, 9, 'completed'),
(34, '15', 16, 'FlexiDry Laundry Drying Rack', 3000, 1, 9, 'completed'),
(35, '17', 7, 'SparkleClean', 350, 1, 9, ''),
(36, '17', 8, 'SilkTouch Fabric Softener', 450, 1, 9, 'completed'),
(37, '18', 7, 'SparkleClean', 350, 1, 9, ''),
(38, '22', 104, 'Ecover ', 683, 2, 43, ''),
(39, '22', 116, 'Dylon', 2000, 4, 43, 'pending'),
(40, '23', 37, 'Woolite', 600, 2, 43, ''),
(41, '23', 42, 'Clear Bleach-Free Laundry Stain Remove', 1000, 1, 43, ''),
(42, '23', 34, 'Ariel', 1840, 1, 43, ''),
(43, '23', 65, 'Tide', 500, 1, 43, ''),
(44, '24', 30, 'Krud Kutter Laundry Spot Remover', 1500, 4, 43, ''),
(45, '24', 44, 'HangOn Clothes Drying Rack', 3000, 1, 43, 'pending'),
(46, '24', 35, 'Surf', 500, 1, 43, 'completed'),
(47, '24', 65, 'Tide', 500, 1, 43, 'inprocess'),
(48, '25', 104, 'Ecover ', 683, 1, 44, ''),
(49, '25', 69, 'Brite', 388, 1, 44, 'inprocess');

-- --------------------------------------------------------

--
-- Table structure for table `service_order`
--

CREATE TABLE `service_order` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(250) NOT NULL,
  `price` int(11) NOT NULL,
  `Total_Items` varchar(250) NOT NULL,
  `pick_up_location` varchar(250) NOT NULL,
  `drop_off_location` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL,
  `service id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `service_order`
--

INSERT INTO `service_order` (`id`, `user_id`, `title`, `price`, `Total_Items`, `pick_up_location`, `drop_off_location`, `status`, `service id`) VALUES
(1, 9, 'Exquisite Wedding Dress Preservation Service', 6000, '', 'hnbgvf', 'bvf', 'completed', 17),
(2, 9, 'Exquisite Wedding Dress Preservation Service', 6000, '8', 'nhgbt', 'hygtfv', 'pending', 17),
(3, 9, 'Effortless Wash and Fold Service', 250, '5', 'jnhbg', 'bgvf', 'inprocess', 9),
(4, 43, 'Premium Dry Cleaning Service', 1000, '5', 'jnhbg', 'bgvf', '', 10),
(7, 43, 'Professional Mat and Rug Cleaning Service', 5000, '4', 'House # B11 Gulistan Society Quaidabad, District Malir', 'House # B11 Gulistan Society Quaidabad, District Malir', 'pending', 15),
(11, 43, 'Effortless Wash and Fold Service', 250, '5', 'Aptech metro star gate', 'Aptech Metro Star Gate', 'pending', 9),
(12, 44, 'Effortless Wash and Fold Service', 250, '5', 'khi', 'khi', 'inprocess', 9);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `First_name` varchar(250) NOT NULL,
  `Last_Name` varchar(250) NOT NULL,
  `User_Name` varchar(250) NOT NULL,
  `Phone` int(250) NOT NULL,
  `Email` varchar(250) NOT NULL,
  `Password` varchar(250) NOT NULL,
  `City` varchar(250) NOT NULL,
  `State` varchar(250) NOT NULL,
  `Address` varchar(250) NOT NULL,
  `Postal_Code` int(250) NOT NULL,
  `Role` varchar(250) NOT NULL,
  `Status` varchar(250) NOT NULL,
  `date_of_birth` varchar(250) NOT NULL,
  `Gender` varchar(250) NOT NULL,
  `Profile_Picture` varchar(1500) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `First_name`, `Last_Name`, `User_Name`, `Phone`, `Email`, `Password`, `City`, `State`, `Address`, `Postal_Code`, `Role`, `Status`, `date_of_birth`, `Gender`, `Profile_Picture`, `registration_date`) VALUES
(32, 'Abdul', 'Rehman', 'Abdul Rehman', 2147483647, 'abdulrean282@gmail.com', 'b0baee9d279d34fa1dfd71aadb908c3f', 'Karachi', 'Sindh', 'House # B11 Gulistan Society, Quaidabad, Karachi.', 75120, 'admin', 'ban', '10/01/2004', 'male', '453A8755-AA58-4F54-85CF-27725C7BCE94.jpeg', '2023-08-02 13:45:48'),
(40, 'arisha', 'shahzad', 'arisha', 1234567890, 'arisha@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'karachi', 'sindh', 'mujy', 1235, 'user', 'active', '21', 'female', '7.jpeg', '2023-08-16 13:30:00'),
(43, 'Abdul', 'Rehman', 'Abdul Rehman', 2147483647, 'rehmanabdul1445@gmail.com', '06bc1afd75f003b2a1abcd32d10f9147', 'Karachi', 'Sindh', 'House # B11 Gulistan Society, Quaidabad, Karachi.', 75120, 'admin', '', '10/01/2004', 'Male', 'Black Professional Profile Photo Instagram Post.png', '2025-08-13 14:46:21'),
(44, 'Umar', 'Iqbal', 'umar123', 2147483647, 'umar@gmail.com', '53c70f3593e05059a98b52902f5d68ca', 'Karachi', 'sindh', 'House # B11 Gulistan Society, Quaidabad, Karachi.', 75120, 'admin', '', '10/01/2004', 'Male', 'Umar Passport size Photo (1)_page-0001.jpg', '2025-08-24 13:27:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laundaryproducts`
--
ALTER TABLE `laundaryproducts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laundary services`
--
ALTER TABLE `laundary services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monthly_plan`
--
ALTER TABLE `monthly_plan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `new_order`
--
ALTER TABLE `new_order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `ordered_products`
--
ALTER TABLE `ordered_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_order`
--
ALTER TABLE `service_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `laundaryproducts`
--
ALTER TABLE `laundaryproducts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `laundary services`
--
ALTER TABLE `laundary services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `monthly_plan`
--
ALTER TABLE `monthly_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `new_order`
--
ALTER TABLE `new_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `ordered_products`
--
ALTER TABLE `ordered_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `service_order`
--
ALTER TABLE `service_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
