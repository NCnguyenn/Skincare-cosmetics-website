import os
import json
import random

def parse_product_file(filepath):
    data = {
        "name": "",
        "price": 0.0,
        "type": "",
        "skinType": "All Skin Types",
        "isBestSeller": False,
        "isNewArrival": False,
        "description": "",
        "productDetail": "",
        "benefits": "",
        "howToUse": ""
    }
    
    current_block = None
    
    with open(filepath, 'r', encoding='utf-8') as f:
        for line in f:
            stripped = line.strip()
            
            # Check for block headers
            if stripped in ["[DESCRIPTION]", "[PRODUCT_DETAIL]", "[BENEFITS]", "[HOW_TO_USE]"]:
                current_block = stripped
                continue
            
            # If not in a block, parse key-value pairs
            if not current_block:
                if ":" in stripped:
                    key, val = stripped.split(":", 1)
                    key = key.strip().upper()
                    val = val.strip()
                    
                    if key == "NAME":
                        data["name"] = val
                    elif key == "PRICE":
                        try:
                            # Strip any currency symbols or letters, keep numbers and dots
                            cleaned_val = ''.join(c for c in val if c.isdigit() or c == '.')
                            data["price"] = float(cleaned_val) if cleaned_val else 0.0
                        except ValueError:
                            data["price"] = 0.0
                    elif key == "TYPE":
                        data["type"] = val
                    elif key == "SKIN_TYPE":
                        data["skinType"] = val
                    elif key == "BEST_SELLER":
                        data["isBestSeller"] = val.lower() == "true"
                    elif key == "NEW_ARRIVAL":
                        data["isNewArrival"] = val.lower() == "true"
            else:
                # We are inside a block, append the original line to preserve formatting
                if current_block == "[DESCRIPTION]":
                    data["description"] += line
                elif current_block == "[PRODUCT_DETAIL]":
                    data["productDetail"] += line
                elif current_block == "[BENEFITS]":
                    data["benefits"] += line
                elif current_block == "[HOW_TO_USE]":
                    data["howToUse"] += line
                    
    # Clean up trailing/leading whitespace from blocks
    data["description"] = data["description"].strip()
    data["productDetail"] = data["productDetail"].strip()
    data["benefits"] = data["benefits"].strip()
    data["howToUse"] = data["howToUse"].strip()
    
    return data

def main():
    # Calculate absolute paths relative to this script
    script_dir = os.path.dirname(os.path.abspath(__file__))
    project_root = os.path.abspath(os.path.join(script_dir, '..'))
    images_dir = os.path.join(project_root, 'images')
    
    if not os.path.exists(images_dir):
        print(f"Error: Directory {images_dir} does not exist.")
        return
        
    products = []
    
    # Traverse categories
    for category in os.listdir(images_dir):
        category_path = os.path.join(images_dir, category)
        if not os.path.isdir(category_path):
            continue
            
        # Traverse products in category
        for product_folder in os.listdir(category_path):
            product_path = os.path.join(category_path, product_folder)
            if not os.path.isdir(product_path):
                continue
                
            txt_file = os.path.join(product_path, f"{product_folder}.txt")
            if not os.path.exists(txt_file):
                print(f"Warning: {txt_file} not found. Skipping product '{product_folder}'.")
                continue
                
            # Parse the text file
            product_data = parse_product_file(txt_file)
            
            # Map generic type to specific subcategory for shop filters compatibility
            type_mapping = {
                "Body-Lotion-Lavender-Patchouli": "Moisturizers",
                "Ceramides-Restore-Hand-Cream": "Moisturizers",
                "Eucalyptus-Purifying-Body-Wash": "Cleansers",
                "Nourishing-Shea-Body-Butter": "Moisturizers",
                "Bamboo-Ultra-Hydrating-Toner": "Toners",
                "Birch-Moisturizing-Soothing-Gel": "Moisturizers",
                "Centella-Cica-Calming-Toner": "Toners",
                "Green-Tea-Deep-Cleansing": "Cleansers",
                "Mugwort-Calming-Cream": "Moisturizers",
                "Rice-Water-Bright": "Cleansers",
                "Snail-Mucin-96%-Repair-Essence": "Serums",
                "The-Ordinary-Niacinamide-10%": "Serums",
                "Vitamin-C-15%-Brightening-Ampoule": "Serums",
                "Volcanic-Sea-Clay-Detox-Masque": "Masks",
                "Invisible-Shield-Daily-UV-Sunscreen-SPF-50": "Sunscreens",
                "Mineral-Sport-Protection-Sunscreen-SPF-50": "Sunscreens",
                "Soothing-Aloe-Vera-After-Sun-Gel": "Moisturizers",
                "Tone-Up-Glow-Sunscreen-SPF-45": "Sunscreens"
            }
            if product_folder in type_mapping:
                product_data["type"] = type_mapping[product_folder]
            
            # Add defaults and dynamic IDs
            product_data["id"] = product_folder
            product_data["category"] = category
            product_data["brand"] = "GlowCare"
            product_data["rating"] = round(random.uniform(4.5, 5.0), 1)
            product_data["reviews"] = random.randint(10, 500)
            product_data["stock"] = random.randint(10, 50)
            
            # Find images
            primary_image = ""
            gallery = []
            
            valid_exts = ['.png', '.jpg', '.jpeg', '.webp']
            for file in os.listdir(product_path):
                ext = os.path.splitext(file)[1].lower()
                if ext in valid_exts:
                    # Construct relative path suitable for web rendering
                    rel_path = f"images/{category}/{product_folder}/{file}"
                    
                    # URL-encode path segments to handle special characters (+, %, spaces) in browsers
                    import urllib.parse
                    rel_path = "/".join(urllib.parse.quote(part) for part in rel_path.split("/"))
                    
                    # Identify primary vs gallery
                    if file.endswith(f"-1{ext}"):
                        primary_image = rel_path
                    else:
                        gallery.append(rel_path)
            
            # Fallback if primary image not found but gallery has images
            if not primary_image and gallery:
                primary_image = gallery[0]
                gallery = gallery[1:]
                
            # Sort gallery naturally
            gallery.sort()
            
            product_data["image"] = primary_image
            product_data["gallery"] = gallery
            
            products.append(product_data)
            
    # Output to JSON
    output_file = os.path.join(project_root, 'products.json')
    with open(output_file, 'w', encoding='utf-8') as f:
        json.dump(products, f, indent=4, ensure_ascii=False)
        
    print(f"Success: Parsed {len(products)} products.")
    print(f"Success: Generated JSON database at: {output_file}")

if __name__ == "__main__":
    main()
