document.addEventListener('DOMContentLoaded', async () => {
  try {
    const config = window.LUMENORA_PROFILE;
    const provinces = await fetch(config.locationsUrl, { credentials: 'same-origin' }).then(response => {
      if (!response.ok) throw new Error('Location data unavailable');
      return response.json();
    });
    const province = document.querySelector('[name="province_code"]');
    const district = document.querySelector('[name="district_code"]');
    const ward = document.querySelector('[name="ward_code"]');

    if (!province || !district || !ward) return;

    const replaceOptions = (select, rows, placeholder) => {
      select.replaceChildren(new Option(placeholder, ''));
      rows.forEach(row => select.add(new Option(row.name, String(row.code))));
    };
    const selectedProvince = () => provinces.find(row => String(row.code) === province.value);
    const selectedDistrict = () => (selectedProvince()?.districts || []).find(row => String(row.code) === district.value);

    replaceOptions(province, provinces, 'Chọn Tỉnh/Thành');
    province.addEventListener('change', () => {
      replaceOptions(district, selectedProvince()?.districts || [], 'Chọn Quận/Huyện');
      replaceOptions(ward, [], 'Chọn Phường/Xã');
    });
    district.addEventListener('change', () => {
      replaceOptions(ward, selectedDistrict()?.wards || [], 'Chọn Phường/Xã');
    });

    if (config.editingAddress) {
      province.value = String(config.editingAddress.province_code);
      province.dispatchEvent(new Event('change'));
      district.value = String(config.editingAddress.district_code);
      district.dispatchEvent(new Event('change'));
      ward.value = String(config.editingAddress.ward_code);
    }
  } catch (error) {
    document.querySelectorAll('[data-location-select]').forEach(control => { control.disabled = true; });
    const message = document.querySelector('[data-location-error]');
    if (message) message.hidden = false;
  }
});
