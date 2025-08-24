from flask import Flask, request, jsonify
import tensorflow  as tf
import numpy as np
import cv2

app = Flask(__name__)

# Load pre-trained model (e.g., T-shirt classification model)
model = tf.keras.models.load_model('path_to_your_model.h5')

# Product recommendation logic
def get_product_recommendations(item):
    recommendations = {
        'T-shirt': ['Detergent for Colored Clothes', 'Fabric Softener', 'Delicate Wash Service', 'Eco-Friendly Wash'],
        'Jeans': ['Detergent for Dark Clothes', 'Heavy Duty Wash', 'Wrinkle-Free Service'],
        'Shirt': ['Delicate Wash Detergent', 'Ironing Service', 'Stain Removal']
    }
    return recommendations.get(item, [])

# Function to preprocess the uploaded image
def preprocess_image(image_path):
    img = cv2.imread(image_path)
    img = cv2.resize(img, (224, 224))  # Resize image
    img = np.expand_dims(img, axis=0)  # Add batch dimension
    img = img / 255.0  # Normalize image
    return img

# API endpoint to handle image prediction and product recommendation
@app.route('/predict', methods=['POST'])
def predict():
    if 'file' not in request.files:
        return jsonify({'error': 'No file part'}), 400
    
    file = request.files['file']
    if file.filename == '':
        return jsonify({'error': 'No selected file'}), 400

    # Save the uploaded file
    file_path = 'uploaded_image.jpg'
    file.save(file_path)

    # Predict the item type from the image
    img = preprocess_image(file_path)
    prediction = model.predict(img)
    # Assuming classes are ['T-shirt', 'Jeans', 'Shirt', etc.]
    class_names = ['T-shirt', 'Jeans', 'Shirt', 'Jacket', 'Sweater']
    predicted_item = class_names[np.argmax(prediction)]

    # Get product recommendations based on the detected item
    recommendations = get_product_recommendations(predicted_item)

    return jsonify({
        'predicted_item': predicted_item,
        'recommended_products': recommendations
    })

if __name__ == '__main__':
    app.run(debug=True)
