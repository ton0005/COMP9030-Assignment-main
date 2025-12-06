<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta
			name="viewport"
			content="width=device-width, initial-scale=1.0"
		/>
		<title>Submit an Artwork</title>

		<!-- Global CSS -->
		<link
			rel="stylesheet"
			href="../../shared/css/variables.css"
		/>
		<link
			rel="stylesheet"
			href="../../shared/css/reset.css"
		/>
		<link
			rel="stylesheet"
			href="../../shared/css/typography.css"
		/>
		<link
			rel="stylesheet"
			href="../../shared/css/utilities.css"
		/>

		<!-- Component CSS -->
		<link
			rel="stylesheet"
			href="../../components/navbar/navbar.css"
		/>
		<link
			rel="stylesheet"
			href="../../components/footer/footer.css"
		/>
		<link
			rel="stylesheet"
			href="../../components/sidebar/sidebar.css"
		/>

		<!-- Page CSS -->
		<link
			rel="stylesheet"
			href="./submit-artwork.css"
		/>

		<!-- Leaflet CSS -->
		<link
			rel="stylesheet"
			href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
			crossorigin=""
		/>
	</head>
	<body class="dashboard-page">
		<!-- Navbar -->
		<div id="navbar-placeholder"></div>

		<!-- Sidebar -->
		<div id="sidebar-placeholder"></div>

		<main class="main padding">
			<h1><?php echo $id ? 'Edit Artwork Submission' : 'Submit an Artwork'; ?></h1>
			
			<!-- Store ID for JS -->
			<input type="hidden" id="submission-id" value="<?php echo htmlspecialchars($id); ?>">
			
			<form
				id="submit-artwork-form"
				class="artwork-form"
			>
				<h3>Artwork Information</h3>
				<!-- Art Title -->
				<label for="art-title">Art Title <span class="required">*</span></label>
				<input
					placeholder="Enter artwork title"
					type="text"
					id="art-title"
					maxlength="250"
					required
				/>

				<!-- Description -->
				<label for="description"
					>Description <span class="required">*</span></label
				>
				<textarea
					placeholder="Provide artwork description"
					id="description"
					maxlength="2000"
					required
				></textarea>

				<!-- Art Type -->
				<label for="art-type">Art Type <span class="required">*</span></label>
				<select
					id="art-type"
					required
				>
				
					<option value="">Select Art Type</option>
					<option value="Cave Art">Cave Art</option>
					<option value="Mural">Mural</option>
					<option value="Sculpture">Sculpture</option>
			      	<option value="Painting">Painting</option>
            		<option value="Digital">Digital</option>
					<option>Other</option>
				</select>

				<!-- Period Category -->
				<label for="period"
					>Period Category <span class="required">*</span></label
				>
				<select
					id="period"
					required
				>
					<option value="">Select Period</option>
					<option value="Ancient">Ancient</option>
					<option value="Contemporary">Contemporary</option>
				</select>

				<!-- Condition/Quality Notes -->
				<label for="condition">Condition/Quality Notes (Optional)</label>
				<textarea
					placeholder="Provide the condition or quality notes"
					id="condition"
					maxlength="1000"
				></textarea>

				<!-- Image Upload -->
				<div>
					<label>Image Upload <span class="required">*</span></label>
					<p class="input-information">Upload the images of the artwork. Acceptable file types include .jpg,.jpeg,.png,.gif,.tiff.</p>
					<div
						id="image-upload-container"
						class="image-upload-container"
					>
						<div class="image-uploader">
							<div class="image-dropzone">
								<div class="drop-hint">
									<p>Drag & drop images here, or click to browse</p>
									<button type="button" class="btn" id="btnBrowse">Browse</button>
								</div>
								<div class="image-preview"></div>
							</div>
							<input
								class="image-input"
								type="file"
								accept=".jpg,.jpeg,.png,.gif,.tiff"
								multiple
								style="display: none"
							/>
						</div>
					</div>

					<button
						type="button"
						id="add-image"
						class="btn btn-primary"
					>
						Add Another Image
					</button>
				</div>

				<hr class="info-pages-divider">
				<!-- Artist Information -->
				<h3>Artist Information</h3>
				<label>Artist Information <span class="required">*</span></label>
				<div class="artist-info">
					<div class="radio-block">
						<input
						type="radio"
						id="i-am-artist"
						name="artist-option"
						value="self"
						
						/>
						<div class="radio-label">
							<label class="radio-title" for="i-am-artist">I am the artist</label>
							<p class="radio-description">Link this art entry to my profile</p>
						</div>
					</div>
					<div class="radio-block">
						<input
						type="radio"
						id="credit-artist"
						name="artist-option"
						value="credit"
						/>
						<div class="radio-label">
							<label class="radio-title" for="credit-artist">Credit an artist/community</label>
							<p class="radio-description">Please provide the artist name</p>
						</div>
					</div>
					
				</div>
				<label for="artist-name"
					>Artist/Community Name <span class="required">*</span></label
				>
				<input
					type="text"
					id="artist-name"
					value=""
					disabled
					required
				/>

				<!-- Location -->
				<hr class="info-pages-divider">
				<h3>Location Information</h3>
				<label for="location"
					>Select Location <span class="required">*</span></label
				>
				
				<select
					id="location"
					required
				>
					<!-- <option value="">All Regions</option> -->
					<option value="NSW">New South Wales</option>
					<option value="VIC">Victoria</option>
					<option value="QLD">Queensland</option>
					<option value="SA">South Australia</option>
					<option value="WA">Western Australia</option>
					<option value="TAS">Tasmania</option>
					<option value="NT">Northern Territory</option>
					<option value="ACT">Australian Capital Territory</option>
				</select>

				<!-- Map Section with Leaflet -->
				<label>Interactive Map <span class="required">*</span></label>
				<p>Click the area to select location.</p>
				
				<div class="form-group">
					
					<div
						id="art-map"
						style="
							height: 400px;
							border: 1px solid var(--border);
							border-radius: var(--radius);
						"
					></div>
					<input
						type="hidden"
						id="map-lat"
						name="latitude"
					/>
					<input
						type="hidden"
						id="map-lng"
						name="longitude"
					/>
				</div>

				<!-- Sensitivity Level  -->
				<label for="sensitivity-level">Location Sensitivity<span class="required">*</span></label>
				<select
					id="sensitivity-level"
					required
				>
					<option>Select Location Sensitivity Level</option>
					<option value="level-1">Not Sensitive</option>
					<option value="level-2">General Locality</option>
					<option value="level-3">Region Only</option>
			      	<option value="level-4">Hidden</option>
					<option>Other</option>
				</select>

				<label for="location-notes">Location Notes (Optional)</label>
				<textarea
					placeholder="Provide location notes"
					id="location-notes"
					maxlength="1000"
				></textarea>

				<input type="hidden" id="submission_id" value="<!-- existing ID if editing -->" />

				<div class="form-actions">
					<!-- Cancel on left -->
					<button
						type="button"
						class="btn-cancel"
						id="cancel"
					>
						Cancel
					</button>

					<!-- Save Draft and Submit on right -->
					<div class="form-actions-right">
						<button
							type="button"
							class="btn-save-draft"
							id="saveDraftBtn"
						>
							Save Draft
						</button>
						<button
							type="submit"
							class="btn btn-primary"
						>
							Save & Submit
						</button>
					</div>
				</div>
				
			</form>
		</main>

		<div id="footer-placeholder"></div>

		<!-- JS -->
		<script
			type="module"
			src="../../shared/js/loadComponents.js"
		></script>
		<script
			type="module"
			src="./submit-artwork.js"
		></script>
		<!-- Leaflet JS -->
		<script
			src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
			crossorigin=""
		></script>
	</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Gave structure to build upon and translation of ideas into code
#-# END COMMENT BLOCK #-# -->