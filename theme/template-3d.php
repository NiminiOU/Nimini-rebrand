<?php
/*
Template Name: 3D Model Template
*/

$nimini_3d_model_url  = nimini_custom_asset_url( 'assets/models/my_laptop.glb', 'images/my_laptop.glb' );
$nimini_3d_screen_url = nimini_custom_asset_url( 'assets/images/nimini-screenshot.png', 'images/nimini-screenshot.png' );

get_header(); ?>

<canvas id="model-canvas" style="width: 100%; height: 100%; display: block;"></canvas>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modelUrl = <?php echo wp_json_encode( $nimini_3d_model_url ); ?>;
    const screenTextureUrl = <?php echo wp_json_encode( $nimini_3d_screen_url ); ?>;

    if (!modelUrl) {
        console.error('Nimini 3D model asset is unavailable.');
        return;
    }

    // Ensure THREE and necessary modules are available
    if (typeof THREE === 'undefined' || typeof THREE.GLTFLoader === 'undefined' || typeof THREE.OrbitControls === 'undefined') {
        console.error('Required scripts are not defined.');
        return;
    }

    // Canvas
    const canvas = document.getElementById('model-canvas');

    // Scene
    const scene = new THREE.Scene();

    // Camera
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.set(2, 2, 3);

    // Renderer
    const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);

    // Light
    const light = new THREE.DirectionalLight(0xffffff, 4.5);
    light.position.set(5, 5, 5);
    scene.add(light);

    // Additional Light
    const pointLight = new THREE.PointLight(0xffffff, 3.5);
    pointLight.position.set(10, 10, 10);
    scene.add(pointLight);

    // Controls
    const controls = new THREE.OrbitControls(camera, renderer.domElement);
    controls.target.set(0, 0.75, 0);
    controls.enableDamping = true;

    // Axes Helper
    const axesHelper = new THREE.AxesHelper(2);
    scene.add(axesHelper);

    // Load the GLB model
    const loader = new THREE.GLTFLoader();
    loader.load(modelUrl, function(gltf) {
        const model = gltf.scene;
        scene.add(model);

        // Center the model
        const box = new THREE.Box3().setFromObject(model);
        const center = box.getCenter(new THREE.Vector3());
        model.position.sub(center);

        // Load the custom screenshot texture
        const textureLoader = new THREE.TextureLoader();
        const screenTexture = screenTextureUrl ? textureLoader.load(screenTextureUrl) : null;

        // Find the screen mesh and apply the texture
        model.traverse(function(node) {
            if (screenTexture && node.isMesh && node.name === 'screen_mesh_name') { // Replace 'screen_mesh_name' with the actual name of the screen mesh in your model
                node.material.map = screenTexture;
                node.material.needsUpdate = true;
            }
        });

        // Animation loop
        function animate() {
            requestAnimationFrame(animate);

            const t = Date.now() * 0.001;
            model.rotation.x = 0
            model.rotation.y = 3.5
            model.position.y = (2 + Math.sin(t)) / 3;

            controls.update(); // Only required if controls.enableDamping = true, or if controls.autoRotate = true
            renderer.render(scene, camera);
        }
        animate();
    }, undefined, function(error) {
        console.error('An error occurred while loading the model:', error);
    });

    // Resize handler
    window.addEventListener('resize', function() {
        renderer.setSize(window.innerWidth, window.innerHeight);
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.render(scene, camera); // Re-render on resize
    });
});
</script>

<?php get_footer(); ?>
