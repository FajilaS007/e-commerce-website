const categoriesData = [
  { id: 1, name: "Fruits", image: "https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&q=80&w=600&h=400" },
  { id: 2, name: "Vegetables", image: "https://images.unsplash.com/photo-1597362925123-77861d3fbac7?auto=format&fit=crop&q=80&w=600&h=400" },
  { id: 3, name: "Beauty Products", image: "https://thumbs.dreamstime.com/b/cosmetic-skin-care-products-body-lotion-hair-shampoo-body-wash-green-leaves-as-background-natural-eco-beauty-organic-skin-318494018.jpg" },
  { id: 4, name: "Oils", image: "https://orientana.pl/cdn/shop/articles/oleje-roslinne-w-kosmetykach-naturalnych_878140f8-9745-4a69-9edc-f184960f78ba.webp?v=1770984310" },
  { id: 5, name: "Fresh Juices", image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS1T2XwZ7hFtAUPO5Dcynt4Je2utjTb2XcIFA&s" },
  { id: 6, name: "Herbal Items", image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9URPZOy7H9FyhHxeibAIBpKT2_uoVRBGIew&s" }
];

const productsData = [
  {
    id: 1,
    name: "Organic Apple Bundle",
    description: "Crisp organic apples full of fiber and flavor.",
    price: 180,
    image: "https://hips.hearstapps.com/hmg-prod/images/apples-at-farmers-market-royalty-free-image-1627321463.jpg?crop=0.796xw:1.00xh;0.103xw,0&resize=640:*",
    category_id: 1,
    rating: 4.3,
    reviews_count: 109
  },
  {
    id: 2,
    name: "Fresh Berries Mix",
    description: "Vitamin-rich organic berries perfect for smoothies and snacks.",
    price: 220,
    image: "https://post.healthline.com/wp-content/uploads/2021/07/berries-1296x728-header.jpg",
    category_id: 1,
    rating: 5,
    reviews_count: 93
  },
  {
    id: 3,
    name: "Sweet Mango Pack",
    description: "Ripe organic mangoes with natural sweetness.",
    price: 150,
    image: "https://m.media-amazon.com/images/I/61SvZX8ZQUL.jpg",
    category_id: 1,
    rating: 4.3,
    reviews_count: 96
  },
  {
    id: 4,
    name: "Green Vegetable Box",
    description: "Fresh leafy greens and vegetables delivered from the farm.",
    price: 140,
    image: "https://www.hjhospitals.org/blogimage/cY7tRNibJOjmIN3cMmIY4KibRxHf5DYblXAtbtKO.jpeg",
    category_id: 2,
    rating: 4.5,
    reviews_count: 106
  },
  {
    id: 5,
    name: "Organic Carrot Bundle",
    description: "Crunchy organic carrots rich in vitamins.",
    price: 85,
    image: "https://www.paudhewale.com/s/660a356584d1ac2391ae69de/69fdb4f086590ff867e6da10/a8005726-a8ac-4094-a989-a0172f24d190.png",
    category_id: 2,
    rating: 4.3,
    reviews_count: 63
  },
  {
    id: 7,
    name: "Organic Soap",
    description: "Natural and Organic Soap for glowing skin.",
    price: 260,
    image: "https://m.media-amazon.com/images/I/61UetoOaiBL._AC_UF1000,1000_QL80_.jpg",
    category_id: 3,
    rating: 4.8,
    reviews_count: 60
  },
  {
    id: 9,
    name: "Revitalizing Shampoo",
    description: "Plant-based shampoo for healthy hair.",
    price: 210,
    image: "https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcSSeJaspZku-BvSe_MaTxt_VQ2KH3F_RfjOFmUM7ZDWozEM8RoMFseFc7MeDngLbNe_5AeOyTnxqGZrOvB4OVQO5cESlivLgiBQJ9nMwr7S&usqp=CAc",
    category_id: 3,
    rating: 4,
    reviews_count: 77
  },
  {
    id: 10,
    name: "Almond Oil",
    description: "Premium Almond oil rich in nutrients and taste.",
    price: 260,
    image: "https://media6.ppl-media.com/mediafiles/blogs/almond_oil_ebdfcbfc4c.jpg",
    category_id: 4,
    rating: 4.3,
    reviews_count: 47
  },
  {
    id: 11,
    name: "Organic Coconut Oil",
    description: "Pure coconut oil for cooking and beauty care.",
    price: 380,
    image: "https://media6.ppl-media.com/mediafiles/blogs/shutterstock_216984226_00ef5c2a26.jpg",
    category_id: 4,
    rating: 4,
    reviews_count: 108
  },
  {
    id: 12,
    name: "Nutritious Olive Oil",
    description: "Rich cold-pressed Olive oil for healthy cooking and healthy skin.",
    price: 220,
    image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWThZAlSvEM3nJ5fvvfFkQBRERoDi8FD0JmRp7Gta1ZV4MrfM8ITZBL64Bw-INIu6_16I0FSFcHfhQOqTUBO5Xdr0oMjl6dswgKcp4dw&s=10",
    category_id: 4,
    rating: 4.9,
    reviews_count: 51
  },
  {
    id: 13,
    name: "Aloe Vera Fresh Juice",
    description: "Cool aloe vera juice for hydration and digestion.",
    price: 180,
    image: "https://www.health.com/thmb/SHw9LIvSoZu09fAMUJeK46Tavrs=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/GettyImages-1348473975-f9ac7d89066f41ff9e5bef3a752ff205.jpg",
    category_id: 5,
    rating: 4.4,
    reviews_count: 100
  },
  {
    id: 14,
    name: "Organic Orange Juice",
    description: "Freshly squeezed orange juice with natural vitamins.",
    price: 160,
    image: "https://images.unsplash.com/photo-1497534446932-c925b458314e?w=400&h=300&fit=crop",
    category_id: 5,
    rating: 4.3,
    reviews_count: 67
  },
  {
    id: 15,
    name: "Sugarcane Juice",
    description: "Sweet and refreshing organic sugarcane juice.",
    price: 120,
    image: "https://juicernet.com/wp-content/uploads/2022/08/sFw1zSLlqpVbvFytZQWdmkniIuBZzXLW1659961246-scaled.jpeg",
    category_id: 5,
    rating: 4.1,
    reviews_count: 91
  },
  {
    id: 16,
    name: "Tulsi Herbal Tea",
    description: "A soothing herbal tea made from tulsi leaves.",
    price: 140,
    image: "https://healthybuddha.in/image/cache/catalog/Tulsi-500x515.jpg",
    category_id: 6,
    rating: 4.7,
    reviews_count: 34
  },
  {
    id: 17,
    name: "Ginger and Lemon Herbal Blend",
    description: "Warm ginger and lemon herbal tea for digestion and comfort.",
    price: 130,
    image: "https://saberhealth.com/wp-content/uploads/2024/11/lemon-ginger-tea.jpg",
    category_id: 6,
    rating: 5,
    reviews_count: 36
  }
];
