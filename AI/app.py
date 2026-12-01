"""Optional demo API for the CS403 AI workstream.

This is NOT a trained image classifier. Real model integration remains separate.
Run locally only: python app.py (after installing Flask).
"""
from flask import Flask, jsonify, request

app = Flask(__name__)
app.config["MAX_CONTENT_LENGTH"] = 5 * 1024 * 1024


@app.post('/api/auto-tag')
def auto_tag_item():
    image = request.files.get('image')
    if image is None or not image.filename:
        return jsonify({'error': 'Chưa có ảnh sản phẩm.'}), 400
    if not (image.mimetype or '').startswith('image/'):
        return jsonify({'error': 'Tệp gửi lên không phải ảnh.'}), 415
    return jsonify({
        'status': 'demo',
        'suggested_tags': [],
        'method': 'stub_not_ai',
        'message': 'Chưa tích hợp mô hình nhận dạng ảnh. Vui lòng nhập danh mục thủ công.'
    })


if __name__ == '__main__':
    app.run(host='127.0.0.1', port=5000, debug=False)
